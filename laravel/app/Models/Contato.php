<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Dados de contato da clínica (uma linha só na tabela).
 *
 * Telefones ficam guardados só com dígitos e DDD; os formatos de exibição
 * e de link são calculados aqui, para não haver versões diferentes do
 * mesmo número espalhadas pelo site.
 *
 * @property string $whatsapp
 * @property string $telefone
 * @property string $email
 * @property string $endereco
 * @property string $endereco_curto
 * @property int $abre
 * @property int $fecha
 */
#[Fillable(['whatsapp', 'telefone', 'email', 'endereco', 'endereco_curto', 'abre', 'fecha'])]
class Contato extends Model
{
    protected $table = 'contato';

    public const CHAVE_CACHE = 'contato';

    /** Dados originais (os mesmos do site estático). */
    public const PADRAO = [
        'whatsapp' => '27998330777',
        'telefone' => '2731203502',
        'email' => 'contato@clinitran.com.br',
        'endereco' => 'R. Ettore Dalmaschio, 85 - Vila Nova, Colatina - ES, 29702-140',
        'endereco_curto' => 'Vila Nova, Colatina (ES)',
        'abre' => 8,
        'fecha' => 17,
    ];

    /** DDD + número: 10 dígitos (fixo) ou 11 (celular). */
    public const FORMATO_TELEFONE = '/^\d{10,11}$/';

    protected function casts(): array
    {
        return [
            'abre' => 'integer',
            'fecha' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CHAVE_CACHE));
        static::deleted(fn () => Cache::forget(self::CHAVE_CACHE));
    }

    /** Os dados atuais; sem nada salvo, os originais. */
    public static function atual(): self
    {
        $atributos = Cache::rememberForever(
            self::CHAVE_CACHE,
            fn () => static::query()->first()?->only(array_keys(self::PADRAO)) ?? self::PADRAO,
        );

        return new self($atributos);
    }

    // ---------- Telefones ----------

    protected function whatsapp(): Attribute
    {
        return Attribute::set(fn (?string $valor) => self::somenteDigitos($valor));
    }

    protected function telefone(): Attribute
    {
        return Attribute::set(fn (?string $valor) => self::somenteDigitos($valor));
    }

    /** "(27) 99833-0777" -> "27998330777"; tira o +55 se vier junto. */
    public static function somenteDigitos(?string $valor): string
    {
        $digitos = preg_replace('/\D/', '', (string) $valor);

        if (strlen($digitos) > 11 && str_starts_with($digitos, '55')) {
            $digitos = substr($digitos, 2);
        }

        return $digitos;
    }

    /** "2731203502" -> "(27) 3120-3502"; "27998330777" -> "(27) 99833-0777". */
    public static function formatarTelefone(string $digitos): string
    {
        if (! preg_match(self::FORMATO_TELEFONE, $digitos)) {
            return $digitos;
        }

        $meio = strlen($digitos) === 11 ? 5 : 4;

        return sprintf('(%s) %s-%s', substr($digitos, 0, 2), substr($digitos, 2, $meio), substr($digitos, 2 + $meio));
    }

    public function telefoneFormatado(): string
    {
        return self::formatarTelefone($this->telefone);
    }

    public function telefoneLink(): string
    {
        return 'tel:+55'.$this->telefone;
    }

    public function whatsappFormatado(): string
    {
        return self::formatarTelefone($this->whatsapp);
    }

    public function whatsappLink(): string
    {
        return 'https://wa.me/55'.$this->whatsapp;
    }

    // ---------- Horário ----------

    public function horarioTexto(): string
    {
        return "Seg. a sex., {$this->abre}h às {$this->fecha}h";
    }

    /**
     * "Aberto agora" ou "Fechado agora · abrimos ...", calculado no servidor
     * (antes era o main.js). Atendimento de segunda a sexta.
     *
     * @return array{aberto: bool, texto: string}
     */
    public function statusAtendimento(CarbonInterface $agora): array
    {
        $hora = $agora->hour + $agora->minute / 60;
        $aberto = $agora->isWeekday() && $hora >= $this->abre && $hora < $this->fecha;

        if ($aberto) {
            return ['aberto' => true, 'texto' => "Aberto agora · atendemos até as {$this->fecha}h"];
        }

        return ['aberto' => false, 'texto' => 'Fechado agora · '.$this->proximaAbertura($agora)];
    }

    private function proximaAbertura(CarbonInterface $agora): string
    {
        $hora = $agora->hour + $agora->minute / 60;

        if ($agora->isWeekday() && $hora < $this->abre) {
            return "abrimos hoje às {$this->abre}h";
        }

        $dias = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];

        for ($i = 1; $i <= 7; $i++) {
            $dia = $agora->copy()->addDays($i);
            if ($dia->isWeekday()) {
                return $i === 1 ? "abrimos amanhã às {$this->abre}h" : "abrimos {$dias[$dia->dayOfWeek]} às {$this->abre}h";
            }
        }

        return '';
    }

    /** "8h às 17h" (marcador {horario} dos textos do painel). */
    public function horarioCurto(): string
    {
        return "{$this->abre}h às {$this->fecha}h";
    }

    /** "08h às 17h", como na página de contato. */
    public function horarioIntervalo(): string
    {
        return sprintf('%02dh às %02dh', $this->abre, $this->fecha);
    }

    /**
     * Dados que o JavaScript usa (status aberto/fechado, formulário e mapa),
     * no mesmo formato do antigo objeto CLINITRAN.contato.
     *
     * @return array{whatsapp: string, email: string, endereco: string, abre: int, fecha: int}
     */
    public function paraJavaScript(): array
    {
        return [
            'whatsapp' => '55'.$this->whatsapp,
            'email' => $this->email,
            'endereco' => $this->endereco,
            'abre' => (int) $this->abre,
            'fecha' => (int) $this->fecha,
        ];
    }
}
