async function fetchCachedRSIData_rsi_crypto() {
    const container = document.querySelector('.widget-container-rsi-crypto');
    if (!container) {
        // Контейнер не найден
        return;
    }

    const url = `${window.location.origin}/wp-json/rsi-crypto/v1/data/`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderRSITable_rsi_crypto(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

function renderRSITable_rsi_crypto(rsiData) {
    const container = document.querySelector('.widget-container-rsi-crypto');

    if (!container) {
        console.error('Контейнер .widget-container-rsi-crypto не найден');
        return;
    }

    // Маппинг тикеров на читаемые названия индексов
    const cryptoNames = {
        'USDT-USD': 'Tether',
        'LTC-USD': 'Litecoin',
        'TRX-USD': 'Tron',
        'ETH-USD': 'Ethereum',
        'SOL-USD' : 'Solana',
    };

    let tableHTML = `
        <table class="rsi-table-crypto">
            <thead>
                <tr>
                    <th>Индекс</th>
                    <th>RSI-2</th><th>RSI-5</th><th>RSI-7</th><th>RSI-9</th><th>RSI-14</th><th>RSI-21</th><th>RSI-50</th>
                </tr>
            </thead>
            <tbody>
    `;

    for (const [ticker, values] of Object.entries(rsiData)) {
        const cryptoName = cryptoNames[ticker] || ticker;

        tableHTML += `
            <tr>
                <td>${cryptoName}</td>
                ${Object.values(values).map(v => `<td>${v.value} <span class="${v.signal === 'Покупать' ? 'buy' : v.signal === 'Продавать' ? 'sell' : 'hold'}">${v.signal}</span></td>`).join('')}
            </tr>
        `;
    }

    tableHTML += '</tbody></table>';
    container.innerHTML = tableHTML;
}

fetchCachedRSIData_rsi_crypto();
