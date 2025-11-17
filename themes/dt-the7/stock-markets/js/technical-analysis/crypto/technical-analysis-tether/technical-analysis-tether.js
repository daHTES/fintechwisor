// Получение данных через REST API

async function fetchTechnicalAnalysisTetherData() {

    const container = document.querySelector('.technical-analysis-crypto-tether-container');

    if (!container) return;


    const url = `${window.location.origin}/wp-json/technical-analysis/tether/v1/data/`;

    try {

        const response = await fetch(url);

        const data = await response.json();


        if (response.ok) {

            renderTechnicalAnalysisTetherTable(data);

        } else {

            console.error('Ошибка загрузки данных:', data.message);

        }

    } catch (error) {

        console.error('Ошибка выполнения запроса:', error);

    }

}


// Рендеринг таблицы с данными

function renderTechnicalAnalysisTetherTable(data) {

    let tabletetherHTML = `
<div class="table-container">
<table class="technical-analysis-crypto-tether-table">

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

            tabletetherHTML += `

<tr>

<td>${name}</td>

<td>${details.value}</td>

<td class="${signalClass}">${details.signal}</td>

</tr>
`;

        }

    }


    tabletetherHTML += '</tbody></table></div>';

    document.querySelector('.technical-analysis-crypto-tether-container').innerHTML = tabletetherHTML;

}


// Определение класса сигнала

function getSignalClass(signal) {

    if (signal === 'Покупать') return 'buy';

    if (signal === 'Продавать') return 'sell';

    return 'hold';

}


// Запуск
fetchTechnicalAnalysisTetherData();