async function fetchPPIndicesData() {

    const url = `${window.location.origin}/wp-json/pivot-points-indices/v1/data/`;

    const response = await fetch(url);

    const data = await response.json();



    if (response.ok) {

        renderPPIndicesTables(data);

    } else {

        console.error('Ошибка загрузки данных:', data.message);

    }

}



function renderPPIndicesTables(ppData) {

    const types = ['classic', 'fibonacci', 'camarilla', 'vudi', 'demark'];



    types.forEach(type => {

        const container = document.querySelector(`.widget-container-pivot-point-indices-${type}`);

        let tableHTML = `

            <table class="pivot-point-indices-${type}">

                <thead>

                    <tr>

                        <th>Фондовый индекс</th>

                        ${Object.keys(ppData[Object.keys(ppData)[0]][type]).map(level => `<th>${level}</th>`).join('')}

                    </tr>

                </thead>

                <tbody>

                    ${Object.entries(ppData).map(([index, values]) => `

                        <tr>

                            <td>${index}</td>

                            ${Object.values(values[type]).map(value => value !== null ? `<td>${value.toFixed(5)}</td>` : '<td>-</td>').join('')}

                        </tr>

                    `).join('')}

                </tbody>

            </table>

        `;

        container.innerHTML = tableHTML;

    });

}



document.addEventListener('DOMContentLoaded', fetchPPIndicesData);

