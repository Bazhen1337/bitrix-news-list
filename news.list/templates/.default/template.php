<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>

<div class="news-list-component">
    <!-- Простая форма фильтра -->
    <form method="GET" class="news-filter">
        <div class="filter-row">
            <input type="text"
                   name="search_title"
                   value="<?= htmlspecialchars($arResult['FILTER_VALUES']['search_title']) ?>"
                   placeholder="Поиск по названию">

            <input type="number"
                   name="filter_cost"
                   value="<?= $arResult['FILTER_VALUES']['filter_cost'] ?>"
                   placeholder="Стоимость от" min="0">

            <select name="date_filter">
                <option value="all" <?= $arResult['FILTER_VALUES']['date_filter'] == 'all' ? 'selected' : '' ?>>Все время</option>
                <option value="month" <?= $arResult['FILTER_VALUES']['date_filter'] == 'month' ? 'selected' : '' ?>>Этот месяц</option>
                <option value="week" <?= $arResult['FILTER_VALUES']['date_filter'] == 'week' ? 'selected' : '' ?>>Эта неделя</option>
            </select>

            <button type="submit">Применить</button>
            <button type="button" onclick="location.href='<?= $APPLICATION->GetCurPage() ?>'">Сбросить</button>
        </div>
    </form>

    <!-- Список новостей -->
    <div class="news-items">
        <? if (!empty($arResult['ITEMS'])): ?>
            <? foreach ($arResult['ITEMS'] as $item): ?>
                <div class="news-item">
                    <h3><?= $item['NAME'] ?></h3>
                    <div class="news-date"><?= FormatDate('d.m.Y', MakeTimeStamp($item['DATE'])) ?></div>

                    <? if ($item['COST']): ?>
                        <div class="news-cost">Стоимость: <?= number_format($item['COST'], 0, ',', ' ') ?> руб.</div>
                    <? endif; ?>

                    <? if ($item['FEATURE']): ?>
                        <div class="news-feature">Особенность: <?= htmlspecialchars($item['FEATURE']) ?></div>
                    <? endif; ?>

                    <? if ($item['PREVIEW_TEXT']): ?>
                        <div class="news-preview"><?= $item['PREVIEW_TEXT'] ?></div>
                    <? endif; ?>
                </div>
            <? endforeach; ?>
        <? else: ?>
            <div class="no-items">Новости не найдены</div>
        <? endif; ?>
    </div>

    <!-- Постраничная навигация -->
    <? if ($arResult['NAV_STRING']): ?>
        <div class="news-navigation">
            <?= $arResult['NAV_STRING'] ?>
        </div>
    <? endif; ?>
</div>

<style>
    .news-filter {
        margin-bottom: 20px;
        padding: 15px;
        background: #f5f5f5;
        border-radius: 5px;
    }

    .filter-row {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-row input,
    .filter-row select {
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 3px;
    }

    .filter-row button {
        padding: 8px 15px;
        background: #0066cc;
        color: white;
        border: none;
        border-radius: 3px;
        cursor: pointer;
    }

    .filter-row button:hover {
        background: #0052a3;
    }

    .news-item {
        border: 1px solid #e0e0e0;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 5px;
    }

    .news-item h3 {
        margin: 0 0 10px 0;
        color: #333;
    }

    .news-date {
        color: #666;
        font-size: 0.9em;
        margin-bottom: 5px;
    }

    .news-cost {
        color: #d63384;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .news-feature {
        color: #0d6efd;
        margin-bottom: 10px;
    }

    .news-preview {
        color: #555;
        line-height: 1.4;
    }

    .no-items {
        text-align: center;
        padding: 40px;
        color: #666;
    }

    .news-navigation {
        margin-top: 20px;
        text-align: center;
    }
</style>