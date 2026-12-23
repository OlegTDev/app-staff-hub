export interface DeclinedName {
  genitive: string;
  dative: string;
}

type Gender = 'm' | 'f';

const FEMALE_PATRONYMIC = /(инична|ична|овна|евна)$/;
const MALE_PATRONYMIC = /(ильич|ович|евич|ич)$/;

// Мужские имена, оканчивающиеся на -а/-я (в отличие от женских)
const MALE_FIRST_ENDING_A_Y = new Set([
  'никита', 'илья', 'лёва', 'лева', 'фома', 'кузьма', 'савва', 'савватий',
]);

/**
 * Склонение полного ФИО в формы родительного ("кого?") и дательного ("кому?") падежей.
 * Правила покрывают типовые русские фамилии, имена и отчества.
 * Используется как автоподсказка — результат всегда можно отредактировать вручную.
 */
export function declineFio(fio: string): DeclinedName {
  const parts = fio.trim().split(/\s+/).filter(Boolean);

  if (parts.length < 2) {
    const value = fio.trim();
    return { genitive: value, dative: value };
  }

  let [lastName, firstName, ...rest] = parts;

  // Учёт формата «Имя Отчество Фамилия» (патроним на второй позиции)
  if (parts.length >= 3 && isPatronymic(parts[1])) {
    const [, middle, last] = parts;
    [firstName, lastName] = [parts[0], last];
    rest = [middle];
  }

  const middleName = rest.length > 0 ? rest.join(' ') : undefined;
  const gender = detectGender(firstName, middleName);

  const [lastGen, lastDat] = declineSurname(lastName, gender);
  const [firstGen, firstDat] = declineFirstName(firstName, gender);

  const genitive = [lastGen, firstGen];
  const dative = [lastDat, firstDat];

  if (middleName) {
    const [middleGen, middleDat] = declinePatronymic(middleName, gender);
    genitive.push(middleGen);
    dative.push(middleDat);
  }

  return { genitive: genitive.join(' '), dative: dative.join(' ') };
}

function isPatronymic(word: string): boolean {
  const lower = word.toLowerCase();
  return FEMALE_PATRONYMIC.test(lower) || MALE_PATRONYMIC.test(lower);
}

function detectGender(firstName: string, middleName?: string): Gender {
  const first = firstName.toLowerCase();

  if (middleName) {
    const middle = middleName.toLowerCase();
    if (FEMALE_PATRONYMIC.test(middle)) return 'f';
    if (MALE_PATRONYMIC.test(middle)) return 'm';
  }

  if (/[ая]$/.test(first) && !MALE_FIRST_ENDING_A_Y.has(first)) {
    return 'f';
  }
  return 'm';
}

/**
 * Заменяет найденное окончание слова на формы родительного/дательного падежей.
 * Возвращает null, если окончание не подходит.
 */
function replaceEnding(word: string, re: RegExp, genitive: string, dative: string): [string, string] | null {
  const match = word.match(re);
  if (!match) return null;
  const stem = word.slice(0, word.length - match[0].length);
  return [stem + genitive, stem + dative];
}

// ------------------------ Фамилии ------------------------

function declineEndingA(word: string): [string, string] {
  const stem = word.slice(0, -1);
  // После к/г/х вместо -ы пишется -и
  const genitive = /[кгх]$/.test(stem.toLowerCase()) ? stem + 'и' : stem + 'ы';
  return [genitive, stem + 'е'];
}

function declineSurname(surname: string, gender: Gender): [string, string] {
  const lower = surname.toLowerCase();

  // Неизменяемые фамилии
  if (/(о|е|и|у|ю|ы|ых|их|эк|уа)$/.test(lower)) {
    return [surname, surname];
  }

  if (gender === 'm') {
    const adjective = replaceEnding(surname, /(ский|цкий|ской|цкой)$/, 'ого', 'ому');
    if (adjective) return adjective;

    const possessive = replaceEnding(surname, /(ов|ев|ёв|ин|ын)$/, 'а', 'у');
    if (possessive) return [surname + 'а', surname + 'у'];

    const adjectival = replaceEnding(surname, /(ой|ый|ий)$/, 'ого', 'ому');
    if (adjectival) return adjectival;

    const softSign = replaceEnding(surname, /ь$/, 'я', 'ю');
    if (softSign) return softSign;

    if (/[бвгджзклмнпрстфхцчшщ]$/.test(lower)) {
      return [surname + 'а', surname + 'у'];
    }

    if (/а$/.test(lower)) return declineEndingA(surname);
    if (/я$/.test(lower)) return [surname.slice(0, -1) + 'и', surname.slice(0, -1) + 'е'];
  } else {
    const adjectival = replaceEnding(surname, /(ская|цкая)$/, 'ской', 'ской');
    if (adjectival) return adjectival;

    const possessiveFeminine =
      replaceEnding(surname, /ова$/, 'овой', 'овой')
      ?? replaceEnding(surname, /ева$/, 'евой', 'евой')
      ?? replaceEnding(surname, /ёва$/, 'ёвой', 'ёвой')
      ?? replaceEnding(surname, /ина$/, 'иной', 'иной')
      ?? replaceEnding(surname, /ына$/, 'ыной', 'ыной');
    if (possessiveFeminine) return possessiveFeminine;

    const feminineAdjective = replaceEnding(surname, /ая$/, 'ой', 'ой');
    if (feminineAdjective) return feminineAdjective;

    const feminineSoftAdjective = replaceEnding(surname, /яя$/, 'ей', 'ей');
    if (feminineSoftAdjective) return feminineSoftAdjective;

    if (/а$/.test(lower)) return declineEndingA(surname);
    if (/я$/.test(lower)) return [surname.slice(0, -1) + 'и', surname.slice(0, -1) + 'е'];
  }

  return [surname, surname];
}

// ------------------------ Имена ------------------------

function declineFirstName(firstName: string, gender: Gender): [string, string] {
  const lower = firstName.toLowerCase();

  if (gender === 'm') {
    if (lower === 'пётр') {
      return ['Петра', 'Петру'];
    }
    if (lower === 'лев' || lower === 'лёв') {
      return ['Льва', 'Льву'];
    }

    const iy = replaceEnding(firstName, /ий$/, 'ия', 'ию');
    if (iy) return iy;

    const y = replaceEnding(firstName, /й$/, 'я', 'ю');
    if (y) return y;

    const el = replaceEnding(firstName, /ел$/, 'ла', 'лу');
    if (el) return el;

    const soft = replaceEnding(firstName, /ь$/, 'я', 'ю');
    if (soft) return soft;

    if (/^[а-яё]{2,}$/i.test(firstName) && /[бвгджзйклмнпрстфхцчшщ]$/i.test(lower)) {
      return [firstName + 'а', firstName + 'у'];
    }

    if (/а$/.test(lower)) return declineEndingA(firstName);
    if (/я$/.test(lower)) return [firstName.slice(0, -1) + 'и', firstName.slice(0, -1) + 'е'];
  } else {
    const ia = replaceEnding(firstName, /ия$/, 'ии', 'ии');
    if (ia) return ia;

    const ya = replaceEnding(firstName, /я$/, 'и', 'е');
    if (ya) return ya;

    const a = /а$/.test(lower) ? declineEndingA(firstName) : null;
    if (a) return a;

    const soft = replaceEnding(firstName, /ь$/, 'и', 'и');
    if (soft) return soft;
  }

  return [firstName, firstName];
}

// ------------------------ Отчества ------------------------

function declinePatronymic(middleName: string, gender: Gender): [string, string] {
  if (gender === 'm') {
    return [middleName + 'а', middleName + 'у'];
  }
  // Женские отчества: -овна/-евна/-ична/-инична
  return [middleName.slice(0, -1) + 'ы', middleName.slice(0, -1) + 'е'];
}
