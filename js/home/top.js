function setCommaFormat(num, decPlace) {
    return (Number(num)).toLocaleString(undefined, {minimumFractionDigits: decPlace, maximumFractionDigits: decPlace});
}

// find Polyfill(for IE)
if (!Array.prototype.find) {
    Object.defineProperty(Array.prototype, 'find', {
        value: function (predicate) {
            if (this == null) {
                throw TypeError('"this" is null or not defined')
            }
            var o = Object(this);
            var len = o.length >>> 0
            if (typeof predicate !== 'function') {
                throw TypeError('predicate must be a function')
            }
            var thisArg = arguments[1]
            var k = 0
            while (k < len) {
                var kValue = o[k]
                if (predicate.call(thisArg, kValue, k, o)) {
                    return kValue
                }
                k++
            }
            return undefined
        },
        configurable: true,
        writable: true
    })
}

// ChartJS
Chart.platform.disableCSSInjection = true

/**
 * 画面下部のチャート表示
 */
function topSetGraph(url, targetID, decPlace) {
    $.getJSON(url)
        .done(function (data) {
            var graphLabel = []; // 時刻
            data.forEach(function (value, index) {
                if (index >= data.length - 25) { // 直近24時間
                    graphLabel.push(value.baseDt.slice(4, 6) + '/' + value.baseDt.slice(6, 8) + ' ' + value.baseDt.slice(8, 10) + ':00');
                }
            })
            var graphData = []; // データ
            data.forEach(function (value, index) {
                if (index >= data.length - 25) graphData.push(value.fourValueList[0].calcCloseSpread);
            })
            new Chart($(targetID), {
                type: 'line',
                data: {
                    labels: graphLabel,
                    datasets: [{
                        label: '終値',
                        data: graphData,
                        xAxisID: '',
                        yAxisID: '',
                    }]
                },
                options: {
                    legend: {display: false},
                    elements: {
                        point: {
                            backgroundColor: 'rgba(0,0,0,0)',
                            borderColor: 'rgba(0,0,0,0)',
                        },
                        line: {
                            tension: 0,
                            borderColor: 'rgba(8, 187, 255, 1)',
                            borderWidth: 2,
                            fill: false
                        }
                    },
                    tooltips: {
                        displayColors: false,
                        callbacks: {
                            label: function (tooltipItem, data) {
                                const value = data.datasets[0].data[tooltipItem.index];
                                return `終値: ${setCommaFormat(value, decPlace)}`;
                            }
                        }
                    },
                    scales: {
                        yAxes: [{
                            ticks: {display: false},
                            gridLines: {
                                display: false,
                                drawTicks: false,
                                offsetGridLines: true
                            }
                        }],
                        xAxes: [{
                            ticks: {
                                display: false,
                                callback: function (value, index, values) {
                                    return value.slice(-5) // 時刻のみ
                                }
                            },
                            gridLines: {
                                display: false,
                                drawBorder: true,
                                drawOnChartArea: true,
                                drawTicks: false,
                                offsetGridLines: true
                            }
                        }]
                    }
                }
            })
        })
        .fail(function (jqXHR, textStatus, errorThrown) {
            console.log(errorThrown);
            $(targetID).parents('.graph').addClass('-error');
        });
}

// 買値
function topSetPrice(url, targetID, decPlace) {
    $.getJSON(url)
        .done(function (data) {
            const $stock = $(targetID);
            const buyData = data.find(function (obj) {
                if (obj['buySellCls'] === '3') {
                    return obj;
                }
            })

            $stock.text(setCommaFormat(buyData.price, decPlace));

            if (buyData.indicator === 'UP') {
                $stock.addClass('-up');
            } else if (buyData.indicator === 'DOWN') {
                $stock.addClass('-down');
            }
        })
        .fail(function (jqXHR, textStatus, errorThrown) {
            console.log(errorThrown);
            $(targetID).text('-');
        })
}

/**
 * 画面上部のチャート表示
 */
/**
 * グラフセット
 * @param {*} url priceJSONのURL
 * @param {*} targetID chart表示エリアのID
 * @param {*} color チャートの配色
 * @param {*} upDownID 上昇率を表示するエリアのID
 */
function topSetMiniGraph(url, targetID, color, upDownID, decPlace) {
    $.getJSON(url)
        .done(function (data) {
            var graphLabel = [] // 時刻
            var graphData = [] // データ
            var closingPrice = null // 終値

            data.forEach((value, index) => {
                if (index >= data.length - 26) { // 直近25時間
                    // ラベルの追加 mm/dd hh:00 2021 1029 1500 00
                    graphLabel.push(value.baseDt.slice(4, 6) + '/' + value.baseDt.slice(6, 8) + ' ' + value.baseDt.slice(8, 10) + ':00');
                    // 表示データの追加 (calcCloseSpread)
                    graphData.push(value.fourValueList[0].calcCloseSpread);
                    if (value.baseDt.slice(8, 10) === '15' && index < data.length - 1) {
                        // 最新１つ手前の16時時点のPrice（終値）を使う（同一にすると 15:00台が同じレートになるため）
                        closingPrice = value.fourValueList[0].calcCloseSpread;
                    }
                }
            });

            new Chart($(targetID), {
                type: 'line',
                data: {
                    labels: graphLabel,
                    datasets: [{
                        label: '',
                        data: graphData,
                        xAxisID: '',
                        yAxisID: '',
                    }]
                },
                options: {
                    legend: {display: false},
                    elements: {
                        point: {
                            backgroundColor: 'rgba(0,0,0,0)',
                            borderColor: 'rgba(0,0,0,0)',
                        },
                        line: {
                            tension: 0,
                            borderColor: color,
                            borderWidth: 2,
                            fill: false
                        }
                    },
                    tooltips: {
                        displayColors: false,
                        enabled: false
                    },
                    scales: {
                        yAxes: [{
                            ticks: {display: false},
                            gridLines: {
                                display: false,
                                drawTicks: false,
                                offsetGridLines: true
                            }
                        }],
                        xAxes: [{
                            ticks: {
                                display: false,
                                callback: function (value, index, values) {
                                    return value.slice(-5) // 時刻のみ
                                }
                            },
                            gridLines: {
                                display: false,
                                drawBorder: true,
                                drawOnChartArea: true,
                                drawTicks: false,
                                offsetGridLines: true
                            }
                        }]
                    }
                }
            });

            // 上昇率の表示
            var currentPrice = graphData[graphData.length - 1];
            if (closingPrice !== null) {
                var closingPriceNumber = Number(closingPrice);
                var currentPriceNumber = Number(currentPrice);
                var upDown = (currentPriceNumber / closingPriceNumber - 1) * 100;
                var $updownEle = $(upDownID);
                $updownEle.text(upDown.toFixed(2) + '%');
                if (upDown > 0) {
                    // 上昇の場合
                    $updownEle.addClass('-up');
                } else if (upDown < 0) {
                    // 下降の場合
                    $updownEle.addClass('-down');
                } else {
                    // 変化なしの場合
                }
            } else {
                // 終値が無い場合
                $(upDownID).text('- %');
            }
        }).fail(function (jqXHR, textStatus, errorThrown) {
        console.log(errorThrown);
        $(targetID).parents('.graph').addClass('-error');
    });
}

/**
 * グラフセット
 * @param {*} url priceJSONのURL
 * @param {*} targetID chart表示エリアのID
 * @param {*} color チャートの配色
 * @param {*} upDownID 上昇率を表示するエリアのID
 */
function topSetMiniVirtualGraph(url, targetID, color, upDownID, decPlace, setting) {
    $.getJSON(url)
        .done(function (data) {
            var graphLabel = [] // 時刻
            var graphData = [] // データ
            var closingPrice = null // 終値

            data.forEach((value, index) => {
                if (index >= data.length - 26) { // 直近25時間
                    // ラベルの追加 mm/dd hh:00 2021 1029 1500 00
                    graphLabel.push(value.baseDt.slice(4, 6) + '/' + value.baseDt.slice(6, 8) + ' ' + value.baseDt.slice(8, 10) + ':00');
                    // 表示データの追加 (calcCloseSpread)
                    graphData.push(value.fourValueList[0].calcCloseSpread);
                    if (value.baseDt.slice(8, 10) === '15' && index < data.length - 1) {
                        // 最新１つ手前の16時時点のPrice（終値）を使う（同一にすると 15:00台が同じレートになるため）
                        closingPrice = value.fourValueList[0].calcCloseSpread;
                    }
                }
            });

            new Chart($(targetID), {
                type: 'line',
                data: {
                    labels: graphLabel,
                    datasets: [{
                        label: '',
                        data: graphData,
                        xAxisID: '',
                        yAxisID: '',
                    }]
                },
                options: {
                    legend: {display: false},
                    elements: {
                        point: {
                            backgroundColor: 'rgba(0,0,0,0)',
                            borderColor: 'rgba(0,0,0,0)',
                        },
                        line: {
                            tension: 0,
                            borderColor: color,
                            borderWidth: 2,
                            fill: false
                        }
                    },
                    tooltips: {
                        displayColors: false,
                        enabled: false
                    },
                    scales: {
                        yAxes: [{
                            ticks: {display: false},
                            gridLines: {
                                display: false,
                                drawTicks: false,
                                offsetGridLines: true
                            }
                        }],
                        xAxes: [{
                            ticks: {
                                display: false,
                                callback: function (value, index, values) {
                                    return value.slice(-5) // 時刻のみ
                                }
                            },
                            gridLines: {
                                display: false,
                                drawBorder: true,
                                drawOnChartArea: true,
                                drawTicks: false,
                                offsetGridLines: true
                            }
                        }]
                    }
                }
            });

            // 上昇率の表示
            var currentPrice = graphData[graphData.length - 1];

            closingPrice = graphData[0];
            if (closingPrice !== null) {
                var closingPriceNumber = Number(closingPrice);
                var currentPriceNumber = Number(currentPrice);
                var upDown = (currentPriceNumber / closingPriceNumber - 1) * 100;
                var $updownEle = $(upDownID);
                $updownEle.text(upDown.toFixed(2) + '%');
                if (upDown > 0) {
                    // 上昇の場合
                    $updownEle.addClass('-up');
                } else if (upDown < 0) {
                    // 下降の場合
                    $updownEle.addClass('-down');
                } else {
                    // 変化なしの場合
                }
            } else {
                // 終値が無い場合
                $(upDownID).text('- %');
            }
        }).fail(function (jqXHR, textStatus, errorThrown) {
        console.log(errorThrown);
        $(targetID).parents('.graph').addClass('-error');
    });
}

// 買値のPriceをセット
function topSetMiniPrice(url, targetID, decPlace) {
    $.getJSON(url)
        .done(function (data) {
            const $stock = $(targetID);
            
            const buyData = data.find(function (obj) {

                if (obj['buySellCls'] === '3') {
                    return obj;
                }
            });
            $stock.text(setCommaFormat(buyData.price, decPlace));
        })
        .fail(function (jqXHR, textStatus, errorThrown) {
            console.log(errorThrown);
            $(targetID).text('-');
        });
}

// 買値のPriceをセット
function topSetMiniVirtualPrice(url, targetID, decPlace) {
    $.getJSON(url)
        .done(function (data) {
            const $stock = $(targetID);
            
            const buyData = data.find(function (obj) {

                if (obj['buySellCls'] === '3') {
                    return obj;
                }
            });
            $stock.text(setCommaFormat(buyData.price, decPlace));
        })
        .fail(function (jqXHR, textStatus, errorThrown) {
            console.log(errorThrown);
            $(targetID).text('-');
        });
}

function setPriceGraph () {
    for (const currencyKey in CURRENCIES) {
        const currencyValue = CURRENCIES[currencyKey];
        const ccy = currencyValue['currency'];
        const decPlace = currencyValue['decPlace'];
        const color = currencyValue['color'];
        const datetime = new Date().getTime();
        // btc-graph, btc-stock のような要素
        // topSetGraph(`pricedata/chart/${currencyKey}_TI60_0.json?${datetime}`, `#${ccy}-graph`, decPlace)
        // topSetPrice(`pricedata/twoway/${currencyKey}.json?${datetime}`, `#${ccy}-stock`, decPlace)

        topSetMiniGraph(`pricedata/chart/${currencyKey}_TI60_0.json?${datetime}`, `#${ccy}-graph-mini`, color, `#${ccy}-up_down`, decPlace);
        topSetMiniPrice(`pricedata/twoway/${currencyKey}.json?${datetime}`, `#${ccy}-stock-mini`, decPlace);
    }
}

$(function () {
    setPriceGraph();
    $.get('get_server_info.php?mode=setting').done((data)=>{

        let virtual_array = [];
        if (data['first_virtual_currency'] !== undefined) virtual_array.push(data['first_virtual_currency']);
        if (data['second_virtual_currency'] !== undefined) virtual_array.push(data['second_virtual_currency']);

        virtual_array.map((item, index)=>{
            const key = item.name.toUpperCase() + 'JPY';
            const charthtml = '#'+ item.name + '_jpy .stock-chart';
            const rgb_color = index == 0 ? 'rgba(243, 166, 89, 1)' : 'rgba(25, 166, 89, 1)';
            const currencyValue = {currency: item.name, color: rgb_color, ele: item.name + '_jpy', decPlace: 1, chartHtml: $(charthtml).html()};
            const ccy = currencyValue['currency'];
            const decPlace = currencyValue['decPlace'];
            const color = currencyValue['color'];
            const datetime = new Date().getTime();

            // btc-graph, btc-stock のような要素
            // topSetGraph(`pricedata/chart/${key}_TI60_0.json`, `#${ccy}-graph`, decPlace)
            // topSetPrice(`pricedata/twoway/${key}.json`, `#${ccy}-stock`, decPlace)
    
            topSetMiniVirtualGraph(`pricedata/chart/${key}_TI60_0.json?${datetime}`, `#${ccy}-graph-mini`, color, `#${ccy}-up_down`, decPlace, item);
            topSetMiniVirtualPrice(`pricedata/twoway/${key}.json?${datetime}`, `#${ccy}-stock-mini`, decPlace);

        })
    });
    
    $.get(`import_new_data.php?${new Date().getTime()}`).done((data)=>{
        if (data == "success") {
            setPriceGraph();
        }
    });

});