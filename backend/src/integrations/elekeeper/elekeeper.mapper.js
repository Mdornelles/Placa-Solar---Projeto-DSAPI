export function normalizeStatistics(response) {
    
    // checagem de erro
    if (!response.connOk || response.errCode !== 0) {
        throw new Error('Erro ao consultar geração energética')
    }

    //garimpando se o dado veio certo (PV_ENERGY = Energia fotovoltaica/solar)
    const energy = response.data.energyDataList.find(
        item => item.dataType === 'PV_ENERGY'
    )
    

    if (!energy) {
        throw new Error('Dados energéticos não encontrados')
    }
    //formatando a saída
    return {
        daily: Number(energy.energy1Today), //gerada hoje
        total: Number(energy.energy1Total), //total gerado
        updatedAt: response.data.dataTime, //horario da ultima atualizacao
        unit: 'kWh' //unidade de medida 
    }
}

export function normalizeChartData(response) {
    if (!response.connOk || response.errCode !== 0) {
        throw new Error('Erro ao consultar histórico')
    }

    const { xAxis, yAxis } = response.data //xAxis = Eixo x, yAxis = Eixo y

    const production = yAxis.find(
        item => item.legendKey === 'PV_PRODUCTION'
    )

    if (!production) {
        throw new Error('Histórico não encontrado')
    }

    return xAxis.coordinateList.map((month, index) => ({
        year: Number(production.legendName),
        month: Number(month),
        energy: Number(production.dataList[index])
    }))
}

/*xAxis monitora o eixo x da tabela, ou seja, olha para os meses/dias/anos
yAxis monitora o eixo y da tabela, ou seja, olha para o quanto foi gerado naquela época
ou seja, uma função f(x) */