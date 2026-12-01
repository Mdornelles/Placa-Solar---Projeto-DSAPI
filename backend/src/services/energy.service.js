import{
    getStatistics,
    getChartData
} from '../integrations/elekeeper/elekeeper.client.js'

import {
    normalizeStatistics,
    normalizeChartData
} from '../integrations/elekeeper/elekeeper.mapper.js'

export async function getEnergySummary(){
    const [statisticsResponse, chartResponse] =
        await Promise.all([
            getStatistics(),
            getChartData()
        ])
    const statistics = normalizeStatistics(
        statisticsResponse
    )

    const history = normalizeChartData(chartResponse)

    const currentMonth = Number(
        statistics.updatedAt.split('-')[1] //limpa o código tirando os "-" e depois encontra a localizacao dele e encaixa ele em currentMonth
    )

    const currentYear = Number(
        statistics.updatedAt.split('-')[0] //limpa o código tirando os "-" e depois encontra a localizacao dele e encaixa ele em currentYear
    )

    const yearHistory = history.filter(
        item => item.year === currentYear //ele procura o ano atual e bate com o currentYear
    )

    const monthly = yearHistory.find(
        item => item.month === currentMonth 
    )?.energy ?? null

    const yearly = yearHistory.reduce(
        (total, item) => total + item.energy, 0 //calcula a energia de cada mes e aloca na variável total
    )

    return{
        provider: 'elekeeper',
        source: process.env.ELEKEEPER_MODE === 'mock'
            ? 'mock'
            : 'live',
        daily: statistics.daily,
        monthly,
        yearly: Number(yearly.toFixed(2)),
        total: statistics.total,
        unit: statistics.unit,
        updatedAt: statistics.updatedAt,
        history
    }
    
}