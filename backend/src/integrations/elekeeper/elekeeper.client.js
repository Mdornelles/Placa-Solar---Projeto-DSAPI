import{
    statisticsMock,
    chartMock
} from '../../mocks/elekeeper.mock.js'

export async function getStatistics(){
    return statisticsMock
}
export async function getChartData(){
    return chartMock
}

/*usamos async para que o programa não congela esperando aquela requisição, ou seja, o async informa uma
promise(promessa) que isso vai chegar para o programa*/