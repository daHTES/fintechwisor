async function fetchCachedIndicatorIchimokuForexData() {
    const container = document.querySelector('.widget-container-indicator-echimoku-forex');
    if (!container) {
        return;
    }

    // URL для получения данных из REST API
    const url = `${window.location.origin}/wp-json/indicator-echimoku/forex/v1/data/`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderIndicatorIchimokuForexTable(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

function renderIndicatorIchimokuForexTable(data) {
    const container = document.querySelector('.widget-container-indicator-echimoku-forex');

    if (!container) {
        console.error('Контейнер .widget-container-indicator-echimoku-forex не найден');
        return;
    }

    // Начало таблицы
    let tableForexHTML = `
        <table class="ichimoku-table-forex">
            <thead>
                <tr>
                    <th>Валютная пара</th>
                    <th>Tenkan-sen</th>
                    <th>Kijun-sen</th>
                    <th>Senkou Span A</th>
                    <th>Senkou Span B</th>
                </tr>
            </thead>
            <tbody>
    `;

    // Формирование строк таблицы для каждой валютной пары
    for (const [pair, values] of Object.entries(data)) {
        const formattedPair = pair.replace('=X', '').replace(/(.{3})(.{3})/, '$1/$2');

        tableForexHTML += `
            <tr>
                <td>${formattedPair}</td>
                ${Object.values(values).map(value => `<td>${value.toFixed(2)}</td>`).join('')}
            </tr>
        `;
    }

    // Закрытие таблицы
    tableForexHTML += '</tbody></table>';
    container.innerHTML = tableForexHTML;
}

// Вызов функции для загрузки и отображения данных
fetchCachedIndicatorIchimokuForexData();
