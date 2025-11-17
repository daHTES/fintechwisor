// Получение данных через REST API
async function fetchCachedMAData_ma_indices() {
    
    const container = document.querySelector('.widget-container-ma-indices');
    if (!container) {
        // Контейнер не найден
        return;
    }

    const url = `${window.location.origin}/wp-json/ma-indices/v1/data/`;
    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderMATable_ma_indices(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

// Рендеринг таблицы с данными
function renderMATable_ma_indices(maData) {
    
    const container = document.querySelector('.widget-container-ma-indices');
    
    if (!container) {
        console.error('Контейнер .widget-container-ma-indices не найден');
        return;
    }

    let tableHTML = `
        <table class="ma-table-indices">
            <thead>
                <tr>
                    <th>Фондовый индекс</th>
                    <th>MA5</th><th>MA10</th><th>MA20</th><th>MA50</th><th>MA72</th><th>MA100</th>
                </tr>
            </thead>
            <tbody>
    `;

    for (const [ticker, values] of Object.entries(maData)) {
        const formattedName = getIndexName(ticker);

        tableHTML += `
            <tr>
                <td>${formattedName}</td>
                <td>${formatSignal_ma_indices(values.MA5)}</td>
                <td>${formatSignal_ma_indices(values.MA10)}</td>
                <td>${formatSignal_ma_indices(values.MA20)}</td>
                <td>${formatSignal_ma_indices(values.MA50)}</td>
                <td>${formatSignal_ma_indices(values.MA72)}</td>
                <td>${formatSignal_ma_indices(values.MA100)}</td>
            </tr>
        `;
    }

    tableHTML += '</tbody></table>';
    container.innerHTML = tableHTML;
}


// Сопоставление тикеров с именами индексов
function getIndexName(ticker) {
    const indexNames = {
        '^NDX': 'Nasdaq 100',
        '^GSPC': 'S&P 500',
        '^DJI': 'Dow Jones',
        '^FTSE': 'FTSE 100',
        '^GDAXI': 'DAX 30',
        '^FCHI': 'CAC 40',
        '^N225': 'Nikkei225'
    };

    return indexNames[ticker] || ticker;
}

// Форматирование сигнала для таблицы
function formatSignal_ma_indices(maData) {
    let signal = maData.signal.trim();
    let colorClass = 'hold'; // Удержаться

    if (signal === 'Удержаться') colorClass = 'hold';
    if (signal === 'Покупать') colorClass = 'buy';
    if (signal === 'Продавать') colorClass = 'sell';

    return `${maData.value} <span class="${colorClass}">${signal}</span>`;
}

// Запускаем при загрузке страницы
fetchCachedMAData_ma_indices();
