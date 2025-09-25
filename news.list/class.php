<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

class SimpleNewsList extends CBitrixComponent
{
    public function executeComponent()
    {
        if (!CModule::IncludeModule("iblock")) {
            ShowError("Модуль инфоблоков не установлен");
            return;
        }

        $this->arResult = $this->getNews();
        $this->includeComponentTemplate();
    }

    private function getNews()
    {
        $searchTitle = trim($_GET['search_title'] ?? '');
        $filterCost = intval($_GET['filter_cost'] ?? 0);
        $dateFilter = $_GET['date_filter'] ?? 'all';

        $arFilter = [
            "IBLOCK_ID" => $this->arParams["IBLOCK_ID"],
            "ACTIVE" => "Y"
        ];

        if ($searchTitle) {
            $arFilter["%NAME"] = $searchTitle;
        }

        if ($filterCost > 0) {
            $arFilter[">=PROPERTY_COST"] = $filterCost;
        }

        if ($dateFilter != 'all') {
            $date = $this->getDateRange($dateFilter);
            if ($date) {
                $arFilter[">=DATE_ACTIVE_FROM"] = $date;
            }
        }

        $result = [
            'FILTER_VALUES' => [
                'search_title' => $searchTitle,
                'filter_cost' => $filterCost,
                'date_filter' => $dateFilter
            ],
            'ITEMS' => []
        ];

        $rsElements = CIBlockElement::GetList(
            ["DATE_ACTIVE_FROM" => "DESC"],
            $arFilter,
            false,
            ["nPageSize" => $this->arParams["PAGE_SIZE"]],
            ["ID", "NAME", "DATE_ACTIVE_FROM", "PREVIEW_TEXT", "PROPERTY_COST", "PROPERTY_FEATURE"]
        );

        while ($arElement = $rsElements->GetNext()) {
            $result['ITEMS'][] = [
                'ID' => $arElement['ID'],
                'NAME' => $arElement['NAME'],
                'DATE' => $arElement['DATE_ACTIVE_FROM'],
                'PREVIEW_TEXT' => $arElement['PREVIEW_TEXT'],
                'COST' => $arElement['PROPERTY_COST_VALUE'],
                'FEATURE' => $arElement['PROPERTY_FEATURE_VALUE']
            ];
        }

        $result['NAV_STRING'] = $rsElements->GetPageNavString("Страницы:");

        return $result;
    }

    private function getDateRange($period)
    {
        switch ($period) {
            case 'week':
                return date('d.m.Y', strtotime('monday this week'));
            case 'month':
                return date('d.m.Y', strtotime('first day of this month'));
            default:
                return false;
        }
    }
}
?>