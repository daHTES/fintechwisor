// Получение данных через REST API

async function fetchTechnicalAnalysisUsdCadData() {

    const container = document.querySelector('.technical-analysis-forex-usd-cad-container');

    if (!container) return;


    const url = `${window.location.origin}/wp-json/technical-analysis/usd-cad/v1/data/`;

    try {

        const response = await fetch(url);

        const data = await response.json();


        if (response.ok) {

            renderTechnicalAnalysisUsdCadTable(data);

        } else {

            console.error('Ошибка загрузки данных:', data.message);

        }

    } catch (error) {

        console.error('Ошибка выполнения запроса:', error);

    }

}


// Рендеринг таблицы с данными

function renderTechnicalAnalysisUsdCadTable(data) {

    let tableUsdCadHTML = `
<div class="table-container">
<table class="technical-analysis-forex-usd-cad-table">

<thead>

<tr>

<th>Индикатор</th>

<th>Значение</th>

<th>Сигнал</th>

</tr>

</thead>

<tbody>

`;


    for (const [indicator, values] of Object.entries(data)) {

        for (const [name, details] of Object.entries(values)) {

            const signalClass = getSignalClass(details.signal);

            tableUsdCadHTML += `

<tr>

<td>${name}</td>

<td>${details.value}</td>

<td class="${signalClass}">${details.signal}</td>

</tr>
`;

        }

    }


    tableUsdCadHTML += '</tbody></table></div>';

    document.querySelector('.technical-analysis-forex-usd-cad-container').innerHTML = tableUsdCadHTML;

}


// Определение класса сигнала

function getSignalClass(signal) {

    if (signal === 'Покупать') return 'buy';

    if (signal === 'Продавать') return 'sell';

    return 'hold';

}


// Запуск
fetchTechnicalAnalysisUsdCadData();