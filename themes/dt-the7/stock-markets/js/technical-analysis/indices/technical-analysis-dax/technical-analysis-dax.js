// Получение данных через REST API

async function fetchTechnicalAnalysisDaxData() {

    const container = document.querySelector('.technical-analysis-indices-dax-container');

    if (!container) return;


    const url = `${window.location.origin}/wp-json/technical-analysis/dax/v1/data/`;

    try {

        const redaxonse = await fetch(url);

        const data = await redaxonse.json();


        if (redaxonse.ok) {

            renderTechnicalAnalysisDaxTable(data);

        } else {

            console.error('Ошибка загрузки данных:', data.message);

        }

    } catch (error) {

        console.error('Ошибка выполнения запроса:', error);

    }

}


// Рендеринг таблицы с данными

function renderTechnicalAnalysisDaxTable(data) {

    let tableDaxHTML = `
<div class="table-container">
<table class="technical-analysis-indices-dax-table">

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

            tableDaxHTML += `

<tr>

<td>${name}</td>

<td>${details.value}</td>

<td class="${signalClass}">${details.signal}</td>

</tr>
`;

        }

    }


    tableDaxHTML += '</tbody></table></div>';

    document.querySelector('.technical-analysis-indices-dax-container').innerHTML = tableDaxHTML;

}


// Определение класса сигнала

function getSignalClass(signal) {

    if (signal === 'Покупать') return 'buy';

    if (signal === 'Продавать') return 'sell';

    return 'hold';

}


// Запуск
fetchTechnicalAnalysisDaxData();