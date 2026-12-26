<?php

declare(strict_types=1);

namespace Capibr\Holidays;

/**
 * National: feriado nacional; State: feriado estadual; Optional: ponto facultativo federal,
 * que não é feriado.
 *
 * @api
 */
enum HolidayType: string
{
    case National = 'national';
    case State = 'state';
    case Optional = 'optional';

    /** Quando duas entradas caem na mesma data, vence o menor rank. */
    public function rank(): int
    {
        return match ($this) {
            self::National => 0,
            self::State => 1,
            self::Optional => 2,
        };
    }
}
