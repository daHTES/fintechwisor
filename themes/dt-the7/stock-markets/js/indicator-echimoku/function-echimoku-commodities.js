async function fetchCachedIndicatorIchimokuCommoditiesData() {
    const container = document.querySelector('.widget-container-indicator-echimoku-commodities');
    if (!container) {
        return;
    }

    // URL для получения данных из REST API
    const url = `${window.location.origin}/wp-json/indicator-echimoku/commodities/v1/data/`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderIndicatorIchimokuCommoditiesTable(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

function renderIndicatorIchimokuCommoditiesTable(data) {
    const container = document.querySelector('.widget-container-indicator-echimoku-commodities');

    if (!container) {
        console.error('Контейнер .widget-container-indicator-echimoku-commodities не найден');
        return;
    }

    // Названия криптовалют по тикерам
    const commoditiesNames = {
        'GC=F' : 'Gold',    // Gold
        'SI=F' : 'Silver',   // Silver
        'PL=F' : 'Platinum',  // Platinum
        'CL=F' : 'WTI',   // WTI
        'BZ=F' : 'Brent',   // Brent
        'NG=F' : 'Gas',   // Gas
    };

    // Начало таблицы
    let tableCommoditiesHTML = `
        <table class="ichimoku-table-commodities">
            <thead>
                <tr>
                    <th>Сырье</th>
                    <th>Tenkan-sen</th>
                    <th>Kijun-sen</th>
                    <th>Senkou Span A</th>
                    <th>Senkou Span B</th>
                </tr>
            </thead>
            <tbody>
    `;

    // Заполнение таблицы
    for (const [pair, values] of Object.entries(data)) {
        const name = commoditiesNames[pair] || pair; // если вдруг не найдено — покажем тикер

        tableCommoditiesHTML += `
            <tr>
                <td>${name}</td>
                ${Object.values(values).map(value => `<td>${parseFloat(value).toFixed(2)}</td>`).join('')}
            </tr>
        `;
    }

    tableCommoditiesHTML += '</tbody></table>';
    container.innerHTML = tableCommoditiesHTML;
}

// Вызов функции для загрузки и отображения данных
fetchCachedIndicatorIchimokuCommoditiesData();
