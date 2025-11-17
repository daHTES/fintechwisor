async function fetchCachedRSIData_rsi_indices() {
    const container = document.querySelector('.widget-container-rsi-indices');
    if (!container) {
        // Контейнер не найден
        return;
    }

    const url = `${window.location.origin}/wp-json/rsi-indices/v1/data/`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderRSITable_rsi_indices(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

function renderRSITable_rsi_indices(rsiData) {
    const container = document.querySelector('.widget-container-rsi-indices');

    if (!container) {
        console.error('Контейнер .widget-container-rsi-indices не найден');
        return;
    }

    // Маппинг тикеров на читаемые названия индексов
    const indexNames = {
        '^NDX': 'Nasdaq 100',
        '^GSPC': 'S&P 500',
        '^GDAXI': 'DAX',
        '^FTSE': 'FTSE',
        '^FCHI': 'CAC 40',
        '^N225': 'Nikkei 225',
        '^DJI': 'Dow Jones'
    };

    let tableHTML = `
        <table class="rsi-table-indices">
            <thead>
                <tr>
                    <th>Индекс</th>
                    <th>RSI-2</th><th>RSI-5</th><th>RSI-7</th><th>RSI-9</th><th>RSI-14</th><th>RSI-21</th><th>RSI-50</th>
                </tr>
            </thead>
            <tbody>
    `;

    for (const [ticker, values] of Object.entries(rsiData)) {
        const indexName = indexNames[ticker] || ticker;

        tableHTML += `
            <tr>
                <td>${indexName}</td>
                ${Object.values(values).map(v => `<td>${v.value} <span class="${v.signal === 'Покупать' ? 'buy' : v.signal === 'Продавать' ? 'sell' : 'hold'}">${v.signal}</span></td>`).join('')}
            </tr>
        `;
    }

    tableHTML += '</tbody></table>';
    container.innerHTML = tableHTML;
}

fetchCachedRSIData_rsi_indices();
