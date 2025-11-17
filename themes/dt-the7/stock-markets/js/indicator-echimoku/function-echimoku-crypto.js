async function fetchCachedIndicatorIchimokuCryptoData() {
    const container = document.querySelector('.widget-container-indicator-echimoku-crypto');
    if (!container) {
        return;
    }

    // URL для получения данных из REST API
    const url = `${window.location.origin}/wp-json/indicator-echimoku/crypto/v1/data/`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderIndicatorIchimokuCryptoTable(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

function renderIndicatorIchimokuCryptoTable(data) {
    const container = document.querySelector('.widget-container-indicator-echimoku-crypto');

    if (!container) {
        console.error('Контейнер .widget-container-indicator-echimoku-crypto не найден');
        return;
    }

    // Названия криптовалют по тикерам
    const cryptoNames = {
        'USDT-USD': 'Tether',
        'LTC-USD': 'Litecoin',
        'TRX-USD': 'Tron',
        'ETH-USD': 'Ethereum',
        'SOL-USD': 'Solana'
    };

    // Начало таблицы
    let tableCryptoHTML = `
        <table class="ichimoku-table-crypto">
            <thead>
                <tr>
                    <th>Криптовалюта</th>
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
        const name = cryptoNames[pair] || pair; // если вдруг не найдено — покажем тикер

        tableCryptoHTML += `
            <tr>
                <td>${name}</td>
                ${Object.values(values).map(value => `<td>${parseFloat(value).toFixed(2)}</td>`).join('')}
            </tr>
        `;
    }

    tableCryptoHTML += '</tbody></table>';
    container.innerHTML = tableCryptoHTML;
}
// Вызов функции для загрузки и отображения данных
fetchCachedIndicatorIchimokuCryptoData();
