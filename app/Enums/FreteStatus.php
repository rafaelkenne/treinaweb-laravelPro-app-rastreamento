<?php

namespace App\Enums;

enum FreteStatus: string
{
    case EM_TRANSITO = 'Em trânsito';
    case SAIU_PARA_ENTREGA = 'Saiu para entrega';
    case ENTREGUE = 'Entregue';

    public function pegarCorEtiqueta(): string{
        return match($this){
            self::EM_TRANSITO => ' bg-yellow-500 text-white',
            self::SAIU_PARA_ENTREGA => ' bg-blue-500 text-white',
            self::ENTREGUE => ' bg-green-500 text-white'
        };
    }

    public static function fromName(string $name): ?FreteStatus
    {
        foreach(FreteStatus::cases() as $case){
            if($case->name === $name){
                return $case;
            }
        }

        return null;
    }

    public static function toNameValueArray(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(object $case) => [$case->name => $case->value])
            ->toArray();
    }
}
