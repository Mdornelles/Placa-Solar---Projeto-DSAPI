export const statisticsMock = {
    conn0k: true,
    errCode: 0,
    data : {
        dataTime: "2026-11-28",
        energyDataList: [
            {
                dataType: "PV_ENERGY",
                energy1Today: 6.86,
                energy1Total: 4838.53
            }
        ]
    }
}

export const chartMock = {
    conn0k: true,
    errCode: 0,
    data: {
        xAxis:{
            coordinateList: [
                "1", "2", "3", "4", "5", "6", "7",
                "8", "9", "10", "11", "12"
            ]
        },
        yAxis: [
            {
                legendKey: "PV_PRODUCTION",
                legendName: "2026",
                unit: "kWh",
                dataList: [
                    "0", "0", "157.17",
                    "662.34", "537.19", "385.36",
                    "354.44", "464.91", "625.92",
                    "770.29", "879.33", "0"
                ]
            }
        ]
    }

}