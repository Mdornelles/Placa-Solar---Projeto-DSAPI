import {
    statisticsMock,
    chartMock
} from '../../mocks/elekeeper.mock.js'

function createPayload(extra ={}){ //corpo da requisicao
    return{
        appProjectName: 'elekeeper',
        clientCode: 'organization',
        clientDate: new Intl.DateTimeFormat('en-CA',{
            timeZone: 'America/Sao_Paulo'
        }).format(new Date()),
        clientId: 'esolar-monitor-admin',
        lang: 'en',
        orgCode: 'saj',
        plantUid: process.env.ELEKEEPER_PLANT_UID,
        themeColor: 'dark',
        timeStamp: Date.now(),
        ...extra //Spread Operator: serve para especificar requisicoes e não atingir o codigo original
    }
}

async function requestElekeeper(endpoint, payload){ //comunicao HTTP
    const baseUrl = process.env.ELEKEEPER_BASE_URL
    const token = process.env.ELEKEEPER_TOKEN
    const plantUid = process.env.ELEKEEPER_PLANT_UID

    if (!baseUrl || !token || !plantUid){
        throw new Error ('Configurações da Elekeeper incompletas')
    }
    const response = await fetch(`${baseUrl}${endpoint}`,{
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify(payload),
        signal: AbortSignal.timeout(15000) //demorou mais de 15s? Quebra
    })
    if (!response.ok){
        throw new Error(`Erro HTTP: ${response.status}`)
    }
    const result = await response.json() 
    if (result.errCode !== 0 || result.connOk !== true){
        throw new Error(
            `Elekeeper: ${result.errCode} - ${result.errMsg}`
        )
    }
    return result
}

export async function getStatistics(){ //consultando geracao de energia
    if(process.env.ELEKEEPER_MODE === 'mock'){
        return statisticsMock
    }
    return requestElekeeper(
        '/monitor/plantHome/getPlantEnergyStatistics',
        createPayload()
    )
}

export async function getChartData(){ //Consultando histórico mensal
    if (process.env.ELEKEEPER_MODE === 'mock'){
        return chartMock
    }
    return requestElekeeper(
        '/monitor/plant/chart/getCommonChartData',
        createPayload({
            chartCompareType: '1',
            commonChartType: 4
        })
    )
}
/*usamos async para que o programa não congela esperando aquela requisição, ou seja, o async informa uma
promise(promessa) que isso vai chegar para o programa*/

//json.parse/response.json = receber pacote
//json.stringify = enviar pacote