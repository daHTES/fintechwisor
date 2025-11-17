// technical-profile-Dow-Jones.js

const overviewLabels = {
    last_price: 'Последняя цена',
    day_range: 'Дневной диапазон',
    change_1d: 'Изменение за день',
    change_7d: 'Изменение за 7 дней',
    change_10d: 'Изменение за 10 дней',
    change_30d: 'Изменение за 30 дней'
};

const levelsLabels = {
    high_day: 'Максимум дня',
    low_day: 'Минимум дня'
};


// Получение данных с REST API
async function fetchTechnicalProfileDowJones() {
    const container = document.querySelector('.technical-profile-dowjones-container');
    if (!container) return;

    const url = `${window.location.origin}/wp-json/dowjones/v1/technical-profile/`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok) {
            renderTechnicalProfileDowJones(data);
        } else {
            console.error('Ошибка загрузки данных:', data.message);
        }
    } catch (error) {
        console.error('Ошибка выполнения запроса:', error);
    }
}

// Рендеринг таблицы
function renderTechnicalProfileDowJones(data) {
    const container = document.querySelector('.technical-profile-dowjones-container');
    let html = '';

    // Последнее обновление
    html += `<p class="technical-profile-dowjones-updated">Последнее обновление: <span>${data.last_updated || '-'}</span></p>`;

    // ОБЗОР
    if (data.overview) {
        html += `<div class="technical-profile-dowjones-block"><p class="technical-profile-dowjones-title">Обзор</p>`;
    for (const [key, value] of Object.entries(data.overview)) {
    const label = overviewLabels[key] || key;
    html += `<p class="technical-profile-dowjones-row"><span>${label}</span>-> <span>${value}</span></p>`;
    }


        html += `</div>`;
    }

    // УРОВНИ
    if (data.levels) {
        html += `<div class="technical-profile-dowjones-block"><p class="technical-profile-dowjones-title">Ключевые уровни</p>`;
    for (const [key, value] of Object.entries(data.levels)) {
    const label = levelsLabels[key] || key;
    html += `<p class="technical-profile-dowjones-row"><span>${label}</span>-> <span>${value}</span></p>`;
    }

        html += `</div>`;
    }

    // СВЕЧИ
    if (Array.isArray(data.candles)) {
        html += `<div class="technical-profile-dowjones-block"><p class="technical-profile-dowjones-title">Свечи</p>`;
        data.candles.forEach(candle => {
            const change = ((candle.close - candle.open) / candle.open * 100).toFixed(2);
            const changeText = `${change}%`;
            const changeClass = getChangeColorClass(changeText);
            html += `<p class="technical-profile-dowjones-row">
                <span>${candle.date}</span>-> 
                <span>${candle.open.toFixed(5)} → ${candle.close.toFixed(5)}</span> 
                <span class="${changeClass}">(${changeText})</span>
            </p>`;
        });
        html += `</div>`;
    }

    // ИНДИКАТОРЫ + РЕЗЮМЕ
    if (data.summary) {
        html += `<div class="technical-profile-dowjones-block"><p class="technical-profile-dowjones-title">Индикаторы</p>`;
        const indicators = ['MACD', 'ADX', 'STOCH', 'Ichimoku', 'RSI', 'AO'];
        indicators.forEach(indicator => {
            const signal = data.summary[indicator] || '-';
            const signalClass = getSignalClass(signal);
            html += `<p class="technical-profile-dowjones-row">
                <span>${indicator}</span>-> 
                <span class="${signalClass}">${signal}</span>
            </p>`;
        });
        html += `</div>`;

        const verdict = data.summary.verdict || '-';
        const verdictClass = getSignalClass(verdict);
        html += `<div class="technical-profile-dowjones-block"><p class="technical-profile-dowjones-title">Резюме</p>
            <p class="technical-profile-dowjones-row"><span>Итог:</span> <span class="${verdictClass}">${verdict}</span></p>
        </div>`;
    }

    container.innerHTML = html;
}


// Цвет сигнала: Покупать / Продавать / Удержаться
function getSignalClass(signal) {
    switch (signal.toLowerCase()) {
        case 'покупать':
            return 'technical-profile-dowjones-buy';
        case 'продавать':
            return 'technical-profile-dowjones-sell';
        case 'удержаться':
        default:
            return 'technical-profile-dowjones-hold';
    }
}

// Цвет изменения в % (рост / падение)
function getChangeColorClass(change) {
    if (typeof change !== 'string') return '';
    const cleanChange = parseFloat(change.replace('%', '').replace(',', '.'));
    if (isNaN(cleanChange)) return '';
    if (cleanChange > 0) return 'green';
    if (cleanChange < 0) return 'red';
    return '';
}

// Запуск
fetchTechnicalProfileDowJones();