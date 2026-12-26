<p align="center">
  <a href="https://capibr.github.io/bibliotecas/holidays"><img src="https://raw.githubusercontent.com/capibr/.github/main/assets/brand/logo.svg" width="96" alt="Capi, a capivara da Capibr"></a>
</p>

<h1 align="center">capibr/holidays</h1>

<p align="center">
  <strong>Feriados nacionais e estaduais e pontos facultativos federais para PHP.</strong><br>
  Offline, sem dependências de terceiros e com a mesma API em TypeScript, Python e Java.
</p>

<p align="center">
  <a href="https://packagist.org/packages/capibr/holidays"><img src="https://img.shields.io/packagist/v/capibr/holidays?style=flat-square&color=1F9D55&label=packagist" alt="Versão no Packagist"></a>
  <a href="https://github.com/capibr/br/actions/workflows/ci.yml"><img src="https://img.shields.io/github/actions/workflow/status/capibr/br/ci.yml?branch=main&style=flat-square&label=CI" alt="CI"></a>
  <a href="https://github.com/capibr/br/actions/workflows/ci.yml"><img src="https://img.shields.io/badge/cobertura-100%25-1F9D55?style=flat-square" alt="Cobertura 100%"></a>
  <a href="https://www.php.net"><img src="https://img.shields.io/packagist/dependency-v/capibr/holidays/php?style=flat-square&color=15402A&label=php" alt="PHP"></a>
  <a href="https://github.com/capibr/br/blob/main/packages/php/holidays/LICENSE"><img src="https://img.shields.io/badge/licen%C3%A7a-MIT-0E2A1B?style=flat-square" alt="Licença MIT"></a>
</p>

<p align="center">
  <a href="https://capibr.github.io/bibliotecas/holidays"><b>Documentação</b></a> ·
  <a href="https://capibr.github.io/ferramentas/#holidays">Testar no navegador</a> ·
  <a href="https://github.com/capibr/br/tree/main/packages/js/holidays">TypeScript</a> ·
  <a href="https://github.com/capibr/br/tree/main/packages/python/holidays">Python</a> ·
  <a href="https://github.com/capibr/br/tree/main/packages/java/holidays">Java</a>
</p>

<br>

Cobre qualquer ano de 1950 a 9999, com a base legal de cada feriado. As datas fixas vêm da lei de
cada feriado e as móveis (Carnaval, Sexta-feira Santa, Corpus Christi) são contadas a partir da
Páscoa.

## Instalação

```sh
composer require capibr/holidays
```

PHP 8.3 ou mais recente. Sem dependências.

## Uso

```php
use Capibr\Holidays\Holidays;

Holidays::isHoliday('2026-04-21');                 // true (Tiradentes)
Holidays::isHoliday('2026-02-17');                 // false: Carnaval é ponto facultativo
Holidays::isHoliday('2026-02-17', optional: true); // true
Holidays::isHoliday('2026-07-09', 'SP');           // true (Revolução Constitucionalista)
Holidays::isHoliday(new DateTimeImmutable('2026-12-25 23:30')); // true

$holiday = Holidays::nextHoliday('2026-12-23');
$holiday->date;       // '2026-12-25'
$holiday->name;       // 'Natal'
$holiday->type;       // HolidayType::National
$holiday->uf;         // null
$holiday->law;        // 'Lei nº 662/1949, art. 1º (redação da Lei nº 10.607/2002)'
$holiday->dateTime(); // DateTimeImmutable de 2026-12-25 00:00

foreach (Holidays::holidays(2026, 'ES') as $h) {
    echo $h->date, ' ', $h->type->value, ' ', $h->name, PHP_EOL;
}

Holidays::easter(2026); // '2026-04-05'
```

## API

| Método                                         | Devolve         | O que faz                                                                               |
| ---------------------------------------------- | --------------- | --------------------------------------------------------------------------------------- |
| `Holidays::holidays($year, $uf = null)`        | `list<Holiday>` | Feriados e pontos facultativos do ano, em ordem de data; com `$uf`, os do estado também |
| `Holidays::isHoliday($date, $uf, $optional)`   | `bool`          | `true` em feriado nacional ou do estado de `$uf`; ponto facultativo só com `$optional`  |
| `Holidays::nextHoliday($date, $uf, $optional)` | `Holiday`       | O primeiro feriado depois de `$date` (a própria data não conta), com as mesmas regras   |
| `Holidays::easter($year)`                      | `string`        | O domingo de Páscoa do ano                                                              |
| `Holidays::UFS`                                | `list<string>`  | As 27 siglas, em ordem alfabética                                                       |

`$date` é um texto `Y-m-d` ou um `DateTimeInterface` (lido pelo seu próprio dia, com
`format('Y-m-d')` no fuso do objeto). `$uf` segue a regra de UF abaixo. `Holiday` tem as propriedades `date`, `name`, `type` (o enum `HolidayType`: `National`,
`State` ou `Optional`), `uf` e `law`, e o método `dateTime()`. Quando duas regras caem no mesmo
dia, fica uma entrada só: o feriado nacional vence o estadual, que vence o ponto facultativo.

A UF segue a regra de todos os pacotes Capibr (a de `Uf::normalize()` do `capibr/core`, que este
pacote repete sem depender do core): das pontas saem só espaço, tabulação, quebra de linha, retorno
de carro, NUL e tabulação vertical (o que o `trim()` do PHP tira), só as letras ASCII mudam de caixa
e o resultado precisa ser uma das 27 UFs. Assim `' sp '` vale `'SP'`, mas `'S P'`, uma sigla com
espaço sem quebra (U+00A0) e `'ＳＰ'` (letras de largura total) não valem.

Data fora do formato, data que não existe (`'2026-02-30'`), ano fora de 1950 a 9999 e UF
desconhecida lançam `InvalidArgumentException`; `nextHoliday()` sem feriado até 9999 lança
`OutOfRangeException`.

## Datas são datas de calendário

Todas as datas são do calendário gregoriano, sem hora e sem fuso horário: `'2026-04-21'` é o dia
21 de abril de 2026 em qualquer lugar. As contas são feitas em UTC, então o fuso da máquina nunca
muda o dia.

## O que entra

Feriados nacionais (`national`) e pontos facultativos federais (`optional`), de 1950 a 9999. Cada
regra vale a partir do ano em que a lei passou a valer: Tiradentes desde 1951 (Lei nº 1.266/1950),
Nossa Senhora Aparecida desde 1980, Finados desde 2003 (Lei nº 10.607/2002) e o Dia Nacional de
Zumbi e da Consciência Negra desde 2024. A Páscoa segue o algoritmo de Meeus.

| Data       | Nome                                         | `type`     | Desde | Base legal                                                                                                                                                                                |
| ---------- | -------------------------------------------- | ---------- | ----- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 01/01      | Confraternização Universal                   | `national` | todos | [Lei nº 662/1949, art. 1º (redação da Lei nº 10.607/2002)](https://legis.senado.leg.br/norma/542212/publicacao/34620063)                                                                  |
| Páscoa -48 | Carnaval (segunda-feira)                     | `optional` | todos | [Ponto facultativo federal (Portaria MGI nº 11.460/2025)](https://agenciagov.ebc.com.br/noticias/202512/confira-o-calendario-oficial-de-feriados-nacionais-e-pontos-facultativos-em-2026) |
| Páscoa -47 | Carnaval (terça-feira)                       | `optional` | todos | [Ponto facultativo federal (Portaria MGI nº 11.460/2025)](https://agenciagov.ebc.com.br/noticias/202512/confira-o-calendario-oficial-de-feriados-nacionais-e-pontos-facultativos-em-2026) |
| Páscoa -2  | Paixão de Cristo (Sexta-feira Santa)         | `national` | todos | [Lei nº 9.093/1995, art. 2º; feriado nacional na Portaria MGI nº 11.460/2025](https://planalto.gov.br/ccivil_03/leis/L9093.htm)                                                           |
| 21/04      | Tiradentes                                   | `national` | 1951  | [Lei nº 1.266/1950, art. 3º; Lei nº 662/1949, art. 1º (redação da Lei nº 10.607/2002)](https://www.planalto.gov.br/ccivil_03/leis/l1266impressao.htm)                                     |
| 01/05      | Dia Mundial do Trabalho                      | `national` | todos | [Lei nº 662/1949, art. 1º (redação da Lei nº 10.607/2002)](https://legis.senado.leg.br/norma/542212/publicacao/34620063)                                                                  |
| Páscoa +60 | Corpus Christi                               | `optional` | todos | [Ponto facultativo federal (Portaria MGI nº 11.460/2025)](https://agenciagov.ebc.com.br/noticias/202512/confira-o-calendario-oficial-de-feriados-nacionais-e-pontos-facultativos-em-2026) |
| 07/09      | Independência do Brasil                      | `national` | todos | [Lei nº 662/1949, art. 1º (redação da Lei nº 10.607/2002)](https://legis.senado.leg.br/norma/542212/publicacao/34620063)                                                                  |
| 12/10      | Nossa Senhora Aparecida                      | `national` | 1980  | [Lei nº 6.802/1980, art. 1º](https://www2.camara.leg.br/legin/fed/lei/1980-1987/lei-6802-30-junho-1980-357065-publicacaooriginal-1-pl.html)                                               |
| 02/11      | Finados                                      | `national` | 2003  | [Lei nº 662/1949, art. 1º (redação da Lei nº 10.607/2002)](https://legis.senado.leg.br/norma/552483/publicacao/15677132)                                                                  |
| 15/11      | Proclamação da República                     | `national` | todos | [Lei nº 662/1949, art. 1º (redação da Lei nº 10.607/2002)](https://legis.senado.leg.br/norma/542212/publicacao/34620063)                                                                  |
| 20/11      | Dia Nacional de Zumbi e da Consciência Negra | `national` | 2024  | [Lei nº 14.759/2023, art. 1º](https://www2.camara.leg.br/legin/fed/lei/2023/lei-14759-21-dezembro-2023-795091-publicacaooriginal-170522-pl.html)                                          |
| 25/12      | Natal                                        | `national` | todos | [Lei nº 662/1949, art. 1º (redação da Lei nº 10.607/2002)](https://legis.senado.leg.br/norma/542212/publicacao/34620063)                                                                  |

Ponto facultativo não é feriado: é o dia em que o governo federal dispensa o expediente dos seus
órgãos. O pacote traz só os que caem em data calculável (segunda e terça de Carnaval e Corpus
Christi); a Quarta-feira de Cinzas (até as 14h), o Dia do Servidor Público (que a portaria anual
costuma mudar de dia) e as tardes de 24 e 31 de dezembro ficam de fora.

A Sexta-feira Santa é, pela Lei nº 9.093/1995, um feriado religioso declarado pelos municípios; o
calendário federal (Portaria MGI nº 11.460/2025) a trata como feriado nacional, e o pacote também.

## Feriados estaduais

Só entram feriados que uma fonte oficial confirma (portarias de feriados dos tribunais e decretos
estaduais, que citam a lei de cada data). Desde: o primeiro ano em que a regra vale. Quando a fonte
dá a data em que a lei passou a valer, o ano sai dela; quando dá só o número e o ano da lei, conta a
partir do ano seguinte; e quando não cita lei com data (artigo de constituição estadual, decreto
anual ou nenhuma norma), conta só a partir do primeiro ano que a fonte confirma. Os anos anteriores
não são afirmados.

| UF  | Data      | Nome                                                        | Desde | Base legal citada pela fonte                                                                                                                                                                                                                                                                 |
| --- | --------- | ----------------------------------------------------------- | ----- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| AC  | 20/01     | Dia do Católico                                             | 2017  | [Lei estadual nº 3.137/2016 (AC)](https://tjac.jus.br/wp-content/uploads/2024/12/Portaria_PRESI_TJAC_5792_2024.pdf)                                                                                                                                                                          |
| AC  | 23/01     | Dia do Evangélico                                           | 2005  | [Lei estadual nº 1.538/2004 (AC)](https://tjac.jus.br/wp-content/uploads/2024/12/Portaria_PRESI_TJAC_5792_2024.pdf)                                                                                                                                                                          |
| AC  | 08/03     | Dia Internacional da Mulher                                 | 2002  | [Lei estadual nº 1.411/2001 (AC)](https://tjac.jus.br/wp-content/uploads/2024/12/Portaria_PRESI_TJAC_5792_2024.pdf)                                                                                                                                                                          |
| AC  | 15/06     | Aniversário do Estado do Acre                               | 1965  | [Lei estadual nº 14/1964 (AC)](https://tjac.jus.br/wp-content/uploads/2024/12/Portaria_PRESI_TJAC_5792_2024.pdf)                                                                                                                                                                             |
| AC  | 05/09     | Dia da Amazônia                                             | 1969  | [Lei estadual nº 243/1968 (AC)](https://tjac.jus.br/wp-content/uploads/2024/12/Portaria_PRESI_TJAC_5792_2024.pdf)                                                                                                                                                                            |
| AC  | 17/11     | Tratado de Petrópolis                                       | 1966  | [Lei estadual nº 57/1965 (AC)](https://tjac.jus.br/wp-content/uploads/2024/12/Portaria_PRESI_TJAC_5792_2024.pdf)                                                                                                                                                                             |
| AL  | 24/06     | São João                                                    | 1994  | [Lei estadual nº 5.508/1993 (AL)](https://www.jfal.jus.br/noticias/6685/Portaria%20n.%20199-2025-feriados-2026.pdf)                                                                                                                                                                          |
| AL  | 29/06     | São Pedro                                                   | 1994  | [Lei estadual nº 5.509/1993 (AL)](https://www.jfal.jus.br/noticias/6685/Portaria%20n.%20199-2025-feriados-2026.pdf)                                                                                                                                                                          |
| AL  | 16/09     | Emancipação Política de Alagoas                             | 2026  | [Decreto estadual nº 106.093/2025 (AL); a fonte não cita lei](https://www.jfal.jus.br/noticias/6685/Portaria%20n.%20199-2025-feriados-2026.pdf)                                                                                                                                              |
| AP  | 19/03     | Dia de São José, Padroeiro do Estado do Amapá               | 2003  | [Lei estadual nº 667/2002 (AP)](https://sintse.tse.jus.br/documentos/2023/Out/31/diario-da-justica-eletronico-tres-destaques/portaria-no-244-2023-torna-publico-o-calendario-de-feriados-para-o-exercicio-de-2024-no-ambito-do-tr)                                                           |
| AP  | 15/05     | Dia de Cabralzinho                                          | 2018  | [Lei estadual nº 2.213/2017 (AP)](https://sintse.tse.jus.br/documentos/2023/Out/31/diario-da-justica-eletronico-tres-destaques/portaria-no-244-2023-torna-publico-o-calendario-de-feriados-para-o-exercicio-de-2024-no-ambito-do-tr)                                                         |
| AP  | 13/09     | Criação do Território Federal do Amapá                      | todos | [Decreto-Lei nº 5.812/1943, citado pelo TRE-AP](https://sintse.tse.jus.br/documentos/2023/Out/31/diario-da-justica-eletronico-tres-destaques/portaria-no-244-2023-torna-publico-o-calendario-de-feriados-para-o-exercicio-de-2024-no-ambito-do-tr)                                           |
| AP  | 20/11     | Dia da Consciência Negra                                    | 2008  | [Lei estadual nº 1.169/2007 (AP)](https://sintse.tse.jus.br/documentos/2023/Out/31/diario-da-justica-eletronico-tres-destaques/portaria-no-244-2023-torna-publico-o-calendario-de-feriados-para-o-exercicio-de-2024-no-ambito-do-tr)                                                         |
| AM  | 05/09     | Elevação do Amazonas à categoria de Província               | 2025  | [Feriado estadual (AM) no calendário do TRT-11 (RA 292/2018); a fonte não cita lei](https://portal.trt11.jus.br/index.php/sociedades/calendarios/calendario-susp/704-elevacao-do-amazonas-a-categoria-de-provincia-8)                                                                        |
| BA  | 02/07     | Independência da Bahia                                      | 1990  | [Constituição do Estado da Bahia, art. 6º, § 3º](https://www.tjba.jus.br/primeiravice/wp-content/uploads/2018/02/constituicaoestadualbahia.pdf)                                                                                                                                              |
| CE  | 25/03     | Data Magna do Ceará                                         | 2026  | [Constituição do Estado do Ceará, art. 18, parágrafo único; Lei nº 9.093/1995, art. 1º, II](https://sintse.tse.jus.br/documentos/2026/Abr/10/diario-da-justica-eletronico-tres-destaques/portaria-conjunta-no-3-2026-altera-o-anexo-da-portaria-conjunta-no-7-de-28-de-novembro-de-2025-que) |
| DF  | 30/11     | Dia do Evangélico                                           | 1996  | [Lei distrital nº 963/1995 (DF)](https://www.tjdft.jus.br/institucional/imprensa/noticias/2020/novembro/tjdft-tem-funcionamento-normal-no-dia-do-evangelico)                                                                                                                                 |
| ES  | Páscoa +8 | Nossa Senhora da Penha                                      | 2020  | [Lei estadual nº 11.010/2019 (ES), art. 1º](https://trf2.jus.br/sites/default/publico/2026-12/sei_2158850_portaria_pres_604_feriados-2027-na-sjes.pdf)                                                                                                                                       |
| MA  | 28/07     | Adesão do Maranhão à Independência                          | 1965  | [Lei estadual nº 2.457/1964 (MA), alterada pela Lei nº 10.520/2016](https://sintse.tse.jus.br/documentos/2025/Jan/22/diario-da-justica-eletronico-tres-destaques/portaria-no-1-2025-disciplina-os-dias-de-feriados-e-pontos-facultativos-no-ano-de-2025-no-ambito)                           |
| MT  | 20/11     | Dia da Consciência Negra                                    | 2003  | [Lei estadual nº 7.879/2002 (MT)](https://sintse.tse.jus.br/documentos/2025/Jan/8/diario-da-justica-eletronico-tres-destaques/portaria-no-493-2024-torna-publico-o-calendario-forense-oficial-do-ano-de-2025-no-ambito-da-justica)                                                           |
| MS  | 11/10     | Criação do Estado de Mato Grosso do Sul                     | 2025  | [Decreto estadual de feriados de 2025 (MS); a fonte não cita lei](https://agenciadenoticias.ms.gov.br/wp-content/uploads/2025/01/decreto-feriados.pdf)                                                                                                                                       |
| PA  | 15/08     | Adesão do Grão-Pará à Independência do Brasil               | 1997  | [Lei estadual nº 5.999/1996 (PA)](https://trf1.jus.br/sjpa/conteudo/SEI_22086919_Portaria_SJPA_Diref_17.pdf)                                                                                                                                                                                 |
| PB  | 05/08     | Data Magna do Estado da Paraíba                             | 2016  | [Lei estadual nº 10.601/2015 (PB), art. 1º](https://sintse.tse.jus.br/documentos/2023/Dez/1/diario-da-justica-eletronico-tres-destaques/portaria-no-359-2023-divulga-o-calendario-de-feriados-civis-da-justica-eleitoral-para-o-exercicio-de-2024)                                           |
| PE  | 06/03     | Data Magna de Pernambuco                                    | 2018  | [Lei estadual nº 16.241/2017 (PE)](https://www.tre-pe.jus.br/institucional/feriados)                                                                                                                                                                                                         |
| PI  | 19/10     | Dia do Piauí                                                | todos | [Lei estadual nº 176/1937 (PI)](https://sintse.tse.jus.br/documentos/2023/Dez/7/diario-da-justica-eletronico-tres-destaques/portaria-no-423-2023-institui-o-calendario-de-feriados-para-o-ano-de-2024-no-ambito-do-tribunal-regional-do-piaui)                                               |
| RJ  | 23/04     | Dia de São Jorge                                            | 2008  | [Lei estadual nº 5.198/2008 (RJ), art. 1º](https://trf2.jus.br/sites/default/publico/motivo-ato/2025-12/SEI_1420331_Portaria_PRES_844.pdf)                                                                                                                                                   |
| RN  | 03/10     | Dia dos Mártires de Cunhaú e Uruaçu                         | 2007  | [Lei estadual nº 8.913/2006 (RN)](https://atos.tjrn.jus.br/files/original111309202501166788e9c5e0a1e.pdf)                                                                                                                                                                                    |
| RS  | 20/09     | Revolução Farroupilha                                       | 1996  | [Lei nº 9.093/1995, art. 1º, II; Decreto estadual nº 36.180/1995 (RS)](https://www.trt4.jus.br/portais/documento-ato/1066534/Portaria%2013%20-%20Calend%C3%A1rio%20Oficial%20de%202027.pdf)                                                                                                  |
| RO  | 04/01     | Instalação do Estado de Rondônia                            | 2011  | [Lei estadual nº 2.291/2010 (RO)](https://sintse.tse.jus.br/documentos/2025/Jan/10/diario-da-justica-eletronico-tres-destaques/portaria-no-9-2025-estabelece-o-calendario-de-feriados-e-pontos-facultativos-no-ambito-da-justica)                                                            |
| RR  | 05/10     | Data Magna do Estado de Roraima                             | 2025  | [Constituição do Estado de Roraima, art. 9º; Lei nº 9.093/1995, art. 1º, II](https://sintse.tse.jus.br/documentos/2025/Jan/7/diario-da-justica-eletronico-tres-destaques/portaria-no-331-2024-dispoe-sobre-os-feriados-e-os-pontos-facultativos-do-exercicio-2025-no-ambito)                 |
| SP  | 09/07     | Revolução Constitucionalista de 1932 (Data Magna do Estado) | 1998  | [Lei estadual nº 9.497/1997 (SP); Lei nº 9.093/1995](https://sintse.tse.jus.br/documentos/2025/Dez/1/diario-da-justica-eletronico-tres-destaques/portaria-no-261-2025-no-exercicio-de-2026-nao-havera-expediente-no-ambito-da-justica-eleitoral-de)                                          |
| SE  | 08/07     | Emancipação Política de Sergipe                             | 2026  | [Constituição do Estado de Sergipe, art. 269](https://sintse.tse.jus.br/documentos/2025/Ago/29/diario-da-justica-eletronico-tres-destaques/portaria-normativa-conjunta-no-27-2025-divulga-o-calendario-relativo-ao-ano-de-2026)                                                              |
| TO  | 15/08     | Dia do Senhor do Bonfim                                     | 2025  | [Lei estadual nº 4.509/2024 (TO)](https://trf1.jus.br/sjto/conteudo/impressos/1697-Portaria_SJTO_Diref_21993179.pdf)                                                                                                                                                                         |
| TO  | 08/09     | Nossa Senhora da Natividade, Padroeira do Tocantins         | 1994  | [Lei estadual nº 627/1993 (TO)](https://trf1.jus.br/sjto/conteudo/impressos/1697-Portaria_SJTO_Diref_21993179.pdf)                                                                                                                                                                           |
| TO  | 05/10     | Criação do Estado do Tocantins                              | 1990  | [Lei estadual nº 98/1989 (TO)](https://trf1.jus.br/sjto/conteudo/impressos/1697-Portaria_SJTO_Diref_21993179.pdf)                                                                                                                                                                            |

Ficaram de fora, por falta de confirmação numa fonte oficial:

- **GO, MG, PR e SC**: nenhum feriado estadual próprio confirmado. Em MG a data magna (21 de abril)
  coincide com Tiradentes; em PR o 19 de dezembro não é feriado estadual (o TRE-PR não o lista); em
  SC as comemorações de 11 de agosto vão para o domingo seguinte, e o 25 de novembro era um projeto
  de lei em 2026. O Dia do Servidor Público de GO e de outros estados vale só para os servidores e
  não entra.
- **Outras datas** que circulam em listas: São José (19/3) no Ceará, 15/8 no Ceará, Carnaval como
  feriado no Rio de Janeiro, 7/8 no Rio Grande do Norte, Dia do Evangélico em Rondônia (18/6) e em
  Alagoas (30/11), São Tiago (25/7) no Amapá e Autonomia (18/3) no Tocantins.
- **Transferências**: a Lei nº 2.126/2009 do Acre deixa o decreto anual mudar a data de feriados
  estaduais (em 2026, o Dia do Católico foi para 22 de janeiro). O pacote traz a data da lei, não a
  transferência de cada ano.

Feriados municipais não entram.

## Fontes

Lidas em 23/12/2026. Cada linha das tabelas acima leva à página da sua regra.

- Lei nº 662/1949 e Lei nº 10.607/2002 (Senado Federal):
  <https://legis.senado.leg.br/norma/542212/publicacao/34620063>,
  <https://legis.senado.leg.br/norma/552483/publicacao/15677132> e
  <https://planalto.gov.br/ccivil_03/leis/2002/_Quadro-2002.htm> (DOU de 20/12/2002).
- Lei nº 662/1949, publicação original (DOU de 13/4/1949):
  <https://www2.camara.leg.br/legin/fed/lei/1940-1949/lei-662-6-abril-1949-347136-publicacaooriginal-1-pl.html>.
- Lei nº 1.266/1950: <https://www.planalto.gov.br/ccivil_03/leis/l1266impressao.htm>.
- Lei nº 6.802/1980:
  <https://www2.camara.leg.br/legin/fed/lei/1980-1987/lei-6802-30-junho-1980-357065-publicacaooriginal-1-pl.html>.
- Lei nº 9.093/1995: <https://planalto.gov.br/ccivil_03/leis/L9093.htm>.
- Lei nº 14.759/2023:
  <https://www2.camara.leg.br/legin/fed/lei/2023/lei-14759-21-dezembro-2023-795091-publicacaooriginal-170522-pl.html>.
- Calendário federal de 2026 (Portaria MGI nº 11.460/2025):
  <https://agenciagov.ebc.com.br/noticias/202512/confira-o-calendario-oficial-de-feriados-nacionais-e-pontos-facultativos-em-2026>.
- Constituição do Estado da Bahia, art. 6º, § 3º:
  <https://www.tjba.jus.br/primeiravice/wp-content/uploads/2018/02/constituicaoestadualbahia.pdf>.
- Feriados estaduais: as portarias e decretos ligados na tabela de cada estado.
- Páscoa: Jean Meeus, _Astronomical Algorithms_, 2ª ed., cap. 8; conferida com o
  `python-dateutil` (`dateutil.easter`) em todos os anos de 1950 a 9999.

## Licença

[MIT](https://github.com/capibr/br/blob/main/packages/php/holidays/LICENSE) · Parte da
[Capibr](https://github.com/capibr), ferramentas abertas para o que só existe no Brasil.
