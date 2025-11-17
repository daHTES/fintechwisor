async function fetchdowjonesPPData() {
    const url = `${window.location.origin}/wp-json/technical-analysis/dowjones/pp/v1/data/`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderdowjonesPPTable(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

function renderdowjonesPPTable(ppData) {
    const container = document.querySelector('.widget-container-technical-analysis-dowjones-pivot-point');
    if (!container) {
        console.warn('Контейнер с классом .widget-container-technical-analysis-dowjones-pivot-point не найден');
        return;
    }

    const types = ['Classic', 'Fibonacci', 'Camarilla', 'Woodie', 'DeMark'];
    const levels = Object.keys(ppData[Object.keys(ppData)[0]].classic); // Получаем уровни из первого элемента

    let tablePPdowjonesHTML = `
<table class="technical-analysis-pivot-point-dowjones">
            <thead>
                <tr>
                    <th>Зоны</th>
                    ${types.map(type => `<th>${type}</th>`).join('')}
                </tr>
            </thead>
            <tbody>
                ${levels.map(level => `
                    <tr>
                        <td>${level}</td>
                        ${Object.keys(ppData).map(pair => {
                            const values = ppData[pair];
                            return types.map(type => {
                                const typeData = values[type.toLowerCase()];
                                const value = typeData ? typeData[level] : null; // Проверяем, существует ли typeData
                                return value !== null && value !== undefined ? `<td>${value.toFixed(4)}</td>` : '<td>-</td>';
                            }).join('');
                        }).join('')}
                    </tr>
                `).join('')}
            </tbody>
        </table>
    `;

    container.innerHTML = tablePPdowjonesHTML;
}

document.addEventListener('DOMContentLoaded', () => {
    const container = document.querySelector('.widget-container-technical-analysis-dowjones-pivot-point');
    if (container) {
        // Запускаем скрипт только если есть контейнер
        fetchdowjonesPPData();
    } //else {
       // console.warn('Контейнер виджета не найден на этой странице.');
    //}
});