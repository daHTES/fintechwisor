async function fetchForexPPData() {
    
    const url = `${window.location.origin}/wp-json/forex-pp/v1/data/`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderForexPPTables(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

function renderForexPPTables(ppData) {
    const types = ['classic', 'fibonacci', 'camarilla', 'vudi', 'demark'];

    types.forEach(type => {
        const container = document.querySelector(`.widget-container-pivot-point-forex-${type}`);
        
        if (!container) {
            // Если контейнер не найден, просто пропустить его
            console.warn(`Контейнер с классом .widget-container-pivot-point-forex-${type} не найден`);
            return;
        }

        let tableHTML = `
            <table class="pivot-point-forex-${type}">
                <thead>
                    <tr>
                        <th>Валютная пара</th>
                        ${Object.keys(ppData[Object.keys(ppData)[0]][type]).map(level => `<th>${level}</th>`).join('')}
                    </tr>
                </thead>
                <tbody>
                    ${Object.entries(ppData).map(([pair, values]) => `
                        <tr>
                            <td>${pair.replace('=X', '').replace(/(.{3})(.{3})/, '$1/$2')}</td>
                            ${Object.values(values[type]).map(value => value !== null ? `<td>${value.toFixed(5)}</td>` : '<td>-</td>').join('')}
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;

        container.innerHTML = tableHTML;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const requiredContainers = ['classic', 'fibonacci', 'camarilla', 'vudi', 'demark']
        .map(type => document.querySelector(`.widget-container-pivot-point-forex-${type}`))
        .filter(Boolean);

    if (requiredContainers.length > 0) {
        // Запускаем скрипт только если есть хотя бы один контейнер
        fetchForexPPData();
    } else {
        console.warn('Ни одного контейнера виджета не найдено на этой странице.');
    }
});
