import{
    getStatistics,
    getChartData
} from '../integrations/elekeeper/elekeeper.client.js'

import {
    normalizeStatistics,
    normalizeChartData
} from '../integrations/elekeeper/elekeeper.mapper.js'

export async function getEnergySummary(){
    const [statiscResponse, chartResponse] =
        await Promise.all([
            getStatistics(),
            getChartData()
        ])
    const statistics = normalizeStatistics(
        statiscResponse
    )

    const history = normalizeChartData(chartResponse)

    const currentMonth = Number(
        statistics.updatedAt.split('-')[1]
    )

    const currentYear = Number(
        statistics.updatedAt.split('-')[0]
    )

    const yearHistory = history.filter(
        item => item.year === currentYear
    )

    const monthly = yearHistory.find(
        item => item.month === currentMonth
    )?.energy ?? null

    const yearly = yearHistory.reduce(
        (total, item) => total + item.energy, 0
    )

    return{
        provider: 'elekeeper',
        source: 'mock',
        daily: statistics.daily,
        monthly,
        yearly: Number(yearly.toFixed(2)),
        total: statistics.total,
        unit: statistics.unit,
        updatedAt: statistics.updatedAt,
        history
    }
    
}