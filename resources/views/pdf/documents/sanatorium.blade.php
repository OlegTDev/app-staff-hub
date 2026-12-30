<?php
/**
 * @var \App\Models\Sanatorium\DocumentSanatoriumPdfMapper $data
 * */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Заявление на санаторно-курортное лечение</title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'sans-serif';
            font-size: 14px;
            line-height: 1.5;
            color: #000;
            margin: 20px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .header-table td {
            vertical-align: top;
            padding: 0;
        }
        .header-right {
            width: 17.5em;
            font-size: 13px;
        }
        .title {
            text-align: center;
            font-size: 16px;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }
        .text-justify {
            text-align: justify;
            text-indent: 30px; /* Красная строка */
        }
        .list-item {
            text-align: justify;
            margin-left: 30px;
        }
        .warning-title {
            text-align: center;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 10px;
        }
        .footer-table {
            width: 100%;
            margin-top: 40px;
            border-collapse: collapse;
        }
        .footer-table td {
            width: 50%;
            vertical-align: bottom;
        }
        .underline {
            border-bottom: 1px solid #000;
            display: inline-block;
            width: 150px;
            text-align: center;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
            </td>
            <td class="header-right">
                Руководителю {{ $data->getOrganizationName() }}<br>
                {{ $data->getManagerName() }}<br>

                от {{ Str::lower($data->getUserPositionGenitive()) }}<br />
                {{ Str::lower($data->getUserDepartmentGenitive()) }}
                {{ $data->getUserOrganization() }} ({{ $data->getUserPlace() }})<br>
                {{ $data->getUserNameGenitive() }}<br>
                тел. раб.: {{ $data->getUserTelephoneInner() }}<br>
                тел. сот.: {{ $data->getUserTelephoneOuter() }}
            </td>
        </tr>
    </table>

    <div class="title">ЗАЯВЛЕНИЕ</div>

    <div class="text-justify">
        @php
            $totalVacationPackages = count($data->getUserRelatives()) + 1;
        @endphp
        Прошу выделить {{ $totalVacationPackages }} {{ trans_choice('documents.count_vacation_packages', $totalVacationPackages, ['count' => $totalVacationPackages]) }}
        мне{{ $totalVacationPackages > 1 ? ' и моей семье' : '' }}:
    </div>

    1. {{ $data->getUserNameDative() }} {{ $data->getUserBirthday() }} г.р., {{ $data->getUserPositionDative() }} {{ $data->getUserDepartmentGenitive() }}
    {{ $data->getUserRelatives() ? ';' : '' }}
    <br />
    @foreach($data->getUserRelatives() as $index => $member)
        {{ $index + 2 }}. {{ $member['type'] }} {{ $member['name'] }} {{ $member['birthdate'] }} г.р.{{ $member['description'] ?? '' }}
        @if(!$loop->last)
            ;<br />
        @endif
    @endforeach

    <div>
        на санаторно-курортное лечение в санаторий «{{ $data->getMainSanatoriumName() }}» {{ $data->getMainSanatoriumCity() }}.
    </div>

    <!-- Условия периода -->
    <div class="text-justify">
        Период отпуска с {{ $data->getVacationDateStart() }} по {{ $data->getVacationDateEnd() }}.
        Желаемая дата заезда:
        @if ($data->anyDateDuringVacation())
            любая дата заезда в период отпуска.
        @else
            с {{ $data->arrivalDateFrom() }} по {{ $data->arrivalDateTo() }}.
        @endif
        В отсутствии желаемого периода в санаторий «{{ $data->getMainSanatoriumName() }}» {{ $data->getMainSanatoriumCity() }}
        @if (count($data->sanatoriumsAdditional()) > 0)
            рассматриваю другие санатории:
            @foreach ($data->sanatoriumsAdditional() as $index => $sanatoriumAdditional)
                {{ $index + 1 }}. «{{ $sanatoriumAdditional['name'] }}» {{ $sanatoriumAdditional['city'] }}
            @endforeach
        @else
            другие санатории не рассматриваю.
        @endif
    </div>

    <div class="text-justify" style="font-style: italic; margin-top: 10px;">
        В случае отказа от путёвок, обязуюсь найти кандидатов на количество
        путёвок выделенных моей семье на санаторно-курортное лечение.
    </div>

    <!-- Подпись и дата -->
    <table class="footer-table">
        <tr>
            <td>{{ $data->appDate() ?? now()->format('d.m.Y') }}</td>
            <td style="text-align: right;">
                {{ $data->getUserName() }} <span class="underline">&nbsp;</span>
            </td>
        </tr>
    </table>

</body>
</html>
