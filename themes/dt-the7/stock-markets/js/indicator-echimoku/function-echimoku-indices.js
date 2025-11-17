async function fetchCachedIndicatorIchimokuIndicesData() {
    const container = document.querySelector('.widget-container-indicator-echimoku-indices');
    if (!container) {
        return;
    }

    // URL для получения данных из REST API
    const url = `${window.location.origin}/wp-json/indicator-echimoku/indices/v1/data/`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderIndicatorIchimokuIndicesTable(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

function renderIndicatorIchimokuIndicesTable(data) {
    const container = document.querySelector('.widget-container-indicator-echimoku-indices');

    if (!container) {
        console.error('Контейнер .widget-container-indicator-echimoku-indices не найден');
        return;
    }

    // Названия криптовалют по тикерам
    const indicesNames = {
        '^NDX' : 'Nasdaq-100', 
        '^GSPC' : 'S&P-500', 
        '^DJI' : 'Dow Jones', 
        '^FTSE' : 'FTSE-100', 
        '^GDAXI' : 'DAX', 
        '^FCHI' : 'CAC-40', 
        '^N225' : 'Nikkei-225',
    };

    // Начало таблицы
    let tableIndicesHTML = `
        <table class="ichimoku-table-indices">
            <thead>
                <tr>
                    <th>Индексы</th>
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
        const name = indicesNames[pair] || pair; // если вдруг не найдено — покажем тикер

        tableIndicesHTML += `
            <tr>
                <td>${name}</td>
                ${Object.values(values).map(value => `<td>${parseFloat(value).toFixed(2)}</td>`).join('')}
            </tr>
        `;
    }

    tableIndicesHTML += '</tbody></table>';
    container.innerHTML = tableIndicesHTML;
}
// Вызов функции для загрузки и отображения данных
fetchCachedIndicatorIchimokuIndicesData();
