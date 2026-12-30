<?php

declare(strict_types=1);

namespace App\Services\Pdf;

use morphos\Russian\Cases;
use morphos\Russian\NounDeclension;

/**
 * Склонение должности и отдела в родительный («от кого?») или дательный («кому?») падеж.
 *
 * Фраза — свободный текст, поэтому она не склоняется целиком (morphos для этого не
 * предназначен). Склоняются только начальные согласуемые слова: ведущие прилагательные
 * («ведущий», «главный» и т.п.) и следующее за ними изменяемое существительное.
 * Остаток (цифры, разряды, аббревиатуры, уже стоящие в родительном падеже зависимые
 * слова) остаётся без изменений. Слова без кириллицы и аббревиатуры из заглавных
 * букв («ИТ», «ООН») не склоняются.
 */
class RussianCaseDeclensionService
{
    /**
     * Окончания прилагательных в именительном падеже (ед. ч.: муж./жен./ср. род).
     * Окончания множественного числа («ые», «ие») намеренно не включены: слова вроде
     * «управление», «здание», «объединение» оканчиваются на «-ие» и являются
     * существительными — их нельзя принимать за прилагательные.
     */
    private const ADJECTIVE_ENDINGS = [
        'ый', 'ий', 'ой',
        'ая', 'яя',
        'ое', 'ее',
    ];

    /**
     * Возвращает фразу в родительном падеже.
     */
    public function genitive(string $phrase): string
    {
        return $this->declinePhrase($phrase, Cases::GENITIVE);
    }

    /**
     * Возвращает фразу в дательном падеже.
     */
    public function dative(string $phrase): string
    {
        return $this->declinePhrase($phrase, Cases::DATIVE);
    }

    private function declinePhrase(string $phrase, string $case): string
    {
        $phrase = trim($phrase);

        if ($phrase === '') {
            return $phrase;
        }

        $words = preg_split('/\s+/u', $phrase);

        if ($words === false) {
            return $phrase;
        }

        $total = count($words);
        $result = [];
        $index = 0;

        // Ведущие прилагательные, согласующиеся с главным существительным:
        // «ведущий специалист» -> «ведущему специалисту», «младший научный сотрудник» -> «младшему научному сотруднику».
        while (
            $index < $total - 1
            && $this->isAdjective($words[$index])
            && $this->isDeclinable($words[$index + 1])
        ) {
            $result[] = $this->decline($words[$index], $case);
            $index++;
        }

        // Главное существительное в начале фразы.
        if ($index < $total) {
            $result[] = $this->decline($words[$index], $case);
            $index++;
        }

        // Остаток (число + разряд, аббревиатуры, зависимые слова) не трогаем.
        $tail = implode(' ', array_slice($words, $index));

        return trim(implode(' ', $result) . ($tail !== '' ? ' ' . $tail : ''));
    }

    private function isAdjective(string $word): bool
    {
        $lower = mb_strtolower($word);

        if (!$this->looksLikeRussianWord($lower)) {
            return false;
        }

        foreach (self::ADJECTIVE_ENDINGS as $ending) {
            if (str_ends_with($lower, $ending)) {
                return true;
            }
        }

        return false;
    }

    private function isDeclinable(string $word): bool
    {
        return $this->looksLikeRussianWord($word) && NounDeclension::isMutable($word, true);
    }

    private function decline(string $word, string $case): string
    {
        if (!$this->looksLikeRussianWord($word)) {
            return $word;
        }

        try {
            return NounDeclension::getCase($word, $case);
        } catch (\Throwable) {
            return $word;
        }
    }

    /**
     * Пропускаем слова без кириллицы и аббревиатуры из заглавных букв («ИТ», «ООН»).
     */
    private function looksLikeRussianWord(string $word): bool
    {
        if (preg_match('/\p{Cyrillic}/u', $word) !== 1) {
            return false;
        }

        // Аббревиатуры целиком из заглавных букв не склоняются.
        if ($word === mb_strtoupper($word) && preg_match('/^\p{Lu}+$/u', $word) === 1) {
            return false;
        }

        return true;
    }
}
