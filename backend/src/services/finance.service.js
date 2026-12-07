import { getEnergySummary } from "./energy.service.js"

export async function getFinanceSummary(){
    const energy = await getEnergySummary()

    const tariff = Number(process.env.ENERGY_TARIFF)
    const investment = Number(process.env.INITIAL_INVESTMENT)

    if(!Number.isFinite(tariff) ||tariff <= 0){
        throw new Error ('Tarifa energética inválida')
    }
    if (!Number.isFinite(investment) || investment <= 0){
        throw new Error ('Investimento inicial inválido')
    }
    const round = value => Number(value.toFixed(2))

    //Calculo:
    const dailySavings = round(energy.daily * tariff)

    const monthlySavings = energy.monthly === null
        ?null
        : round(energy.monthly *tariff)
    
    const yearlySavings = round(energy.yearly * tariff)
    const totalSavings = round(energy.total * tariff)

    // Recuperação do investimento
    const recoveredPercentage = round(
        (totalSavings / investment) * 100
    )

    const remainingInvestment = round(
        Math.max(0, investment - totalSavings)
    )
    
    const roi = round(
        ((totalSavings - investment) / investment) * 100
    )

    // Identificação do período dos dados
    const currentYear = Number(energy.updatedAt.slice(0, 4))
    const currentMonth = Number(energy.updatedAt.slice(5, 7))
    
    // Meses anteriores com geração registrada
    const completedMonths = energy.history.filter(item =>
        item.year === currentYear &&
        item.month < currentMonth &&
        item.energy > 0
    )

    // Média de geração mensal
    const averageMonthlyEnergy = completedMonths.length > 0
        ? completedMonths.reduce(
            (total, item) => total + item.energy, 0
        ) / completedMonths.length
        : 0
    const averageMonthlySavings = averageMonthlyEnergy * tariff

    // Payback
    const estimatedPaybackMonths = averageMonthlySavings > 0
        ? Math.ceil(investment / averageMonthlySavings)
        : null

    const remainingMonths = remainingInvestment === 0
        ? 0
        : averageMonthlySavings > 0
            ? Math.ceil(
                remainingInvestment / averageMonthlySavings
            )
            : null

    // Histórico financeiro
    const history = energy.history.map(item => ({
        year: item.year,
        month: item.month,
        energy: item.energy,
        savings: round(item.energy * tariff)
    }))

    return {
        provider: energy.provider,
        source: energy.source,
        currency: 'BRL',
        estimated: true,
        tariff,
        updatedAt: energy.updatedAt,

        savings: {
            daily: dailySavings,
            monthly: monthlySavings,
            yearly: yearlySavings,
            total: totalSavings
        },

        investment: {
            initial: investment,
            recovered: totalSavings,
            remaining: remainingInvestment,
            recoveredPercentage,
            roi,
            paidOff: totalSavings >= investment
        },

        projection: {
            averageMonthlyEnergy: round(averageMonthlyEnergy),
            averageMonthlySavings: round(averageMonthlySavings),
            estimatedPaybackMonths,
            remainingMonths
        },

        history
    }
}
