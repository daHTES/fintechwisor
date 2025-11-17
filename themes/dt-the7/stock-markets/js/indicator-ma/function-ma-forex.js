// Получение данных через REST API
async function fetchCachedMAData_ma_forex() {
    
    const container = document.querySelector('.widget-container-ma-forex');
    if (!container) {
        // Контейнер не найден
        return;
    }
    
    const url = `${window.location.origin}/wp-json/ma-forex/v1/data/`;
    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderMATable_ma_forex(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}


// Рендеринг таблицы с данными
function renderMATable_ma_forex(maData) {
    
    const container = document.querySelector('.widget-container-ma-forex');
    if (!container) {
        console.error('Контейнер .widget-container-ma-forex не найден');
        return;
    }
    
    let tableHTML = `
        <table class="ma-table-forex">
            <thead>
                <tr>
                    <th>Валютная пара</th>
                    <th>MA5</th><th>MA10</th><th>MA20</th><th>MA50</th><th>MA72</th><th>MA100</th>
                </tr>
            </thead>
            <tbody>
    `;

    for (const [pair, values] of Object.entries(maData)) {
        const formattedPair = pair.replace('=X', '').replace(/(.{3})(.{3})/, '$1/$2');

        tableHTML += `
            <tr>
                <td>${formattedPair}</td>
                <td>${formatSignal_ma_forex(values.MA5)}</td>
                <td>${formatSignal_ma_forex(values.MA10)}</td>
                <td>${formatSignal_ma_forex(values.MA20)}</td>
                <td>${formatSignal_ma_forex(values.MA50)}</td>
                <td>${formatSignal_ma_forex(values.MA72)}</td>
                <td>${formatSignal_ma_forex(values.MA100)}</td>
            </tr>
        `;
    }

    tableHTML += '</tbody></table>';
    container.innerHTML = tableHTML;
}

// Форматирование сигнала для таблицы
function formatSignal_ma_forex(maData) {
    let signal = maData.signal.trim();
    let colorClass = 'hold'; // Удержаться

    if (signal === 'Удержаться') colorClass = 'hold';
    if (signal === 'Покупать') colorClass = 'buy';
    if (signal === 'Продавать') colorClass = 'sell';

    return `${maData.value} <span class="${colorClass}">${signal}</span>`;
}


// Запускаем при загрузке страницы
fetchCachedMAData_ma_forex();