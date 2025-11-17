async function fetchCachedRSIData_rsi_forex() {
    
    
    const container = document.querySelector('.widget-container-rsi-forex');
    if (!container) {
        // Контейнер не найден
        return;
    }
    
    
    const url = `${window.location.origin}/wp-json/rsi-forex/v1/data/`;
    
    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderRSITable_rsi_forex(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}
function renderRSITable_rsi_forex(rsiData) {
    
    const container = document.querySelector('.widget-container-rsi-forex');
    
    if (!container) {
        console.error('Контейнер .widget-container-rsi-forex не найден');
        return;
    }
    
    
    let tableHTML = `
        <table class="rsi-table-forex">
            <thead>
                <tr>
                    <th>Валютная пара</th>
                    <th>RSI-2</th><th>RSI-5</th><th>RSI-7</th><th>RSI-9</th><th>RSI-14</th><th>RSI-21</th><th>RSI-50</th>
                </tr>
            </thead>
            <tbody>
    `;

    for (const [pair, values] of Object.entries(rsiData)) {
        const formattedPair = pair.replace('=X', '').replace(/(.{3})(.{3})/, '$1/$2');

        tableHTML += `
            <tr>
                <td>${formattedPair}</td>
                ${Object.values(values).map(v => `<td>${v.value} <span class="${v.signal === 'Покупать' ? 'buy' : v.signal === 'Продавать' ? 'sell' : 'hold'}">${v.signal}</span></td>`).join('')}
            </tr>
        `;
    }

    tableHTML += '</tbody></table>';
    container.innerHTML = tableHTML;
}

fetchCachedRSIData_rsi_forex();