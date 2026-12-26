<?php

declare(strict_types=1);

// Configuração do Pest para os testes de tests/Unit.

// Roda todos os testes fora de UTC, para que um cálculo que vazasse o fuso horário padrão
// movesse as datas em um dia e falhasse.
date_default_timezone_set('Asia/Tokyo');
