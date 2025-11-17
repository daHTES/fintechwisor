async function fetchPPCommoditiesData() {

    const url = `${window.location.origin}/wp-json/pivot-points-commodities/v1/data/`;

    const response = await fetch(url);

    const data = await response.json();



    if (response.ok) {

        renderPPCommoditiesTables(data);

    } else {

        console.error('Ошибка загрузки данных:', data.message);

    }

}



function renderPPCommoditiesTables(ppData) {

    const types = ['classic', 'fibonacci', 'camarilla', 'vudi', 'demark'];



    types.forEach(type => {

        const container = document.querySelector(`.widget-container-pivot-point-commodities-${type}`);

        let tableHTML = `

            <table class="pivot-point-commodities-${type}">

                <thead>

                    <tr>

                        <th>Сырье</th>

                        ${Object.keys(ppData[Object.keys(ppData)[0]][type]).map(level => `<th>${level}</th>`).join('')}

                    </tr>

                </thead>

                <tbody>

                    ${Object.entries(ppData).map(([commodity, values]) => `

                        <tr>

                            <td>${commodity}</td>

                            ${Object.values(values[type]).map(value => value !== null ? `<td>${value.toFixed(5)}</td>` : '<td>-</td>').join('')}

                        </tr>

                    `).join('')}

                </tbody>

            </table>

        `;

        container.innerHTML = tableHTML;

    });

}



document.addEventListener('DOMContentLoaded', fetchPPCommoditiesData);

