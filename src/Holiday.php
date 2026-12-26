<?php

declare(strict_types=1);

namespace Capibr\Holidays;

use DateTimeImmutable;

/**
 * Um feriado ou ponto facultativo numa data de calendário.
 *
 * @api
 */
final readonly class Holiday
{
    /**
     * @param string $date A data de calendário, Y-m-d.
     * @param string|null $uf O estado de um feriado estadual; null nos nacionais.
     * @param string $law O fundamento legal, como a fonte oficial o nomeia.
     */
    public function __construct(
        public string $date,
        public string $name,
        public HolidayType $type,
        public ?string $uf,
        public string $law,
    ) {
    }

    /** A data à meia-noite no fuso horário padrão (a data de calendário não muda). */
    public function dateTime(): DateTimeImmutable
    {
        return new DateTimeImmutable($this->date);
    }
}
