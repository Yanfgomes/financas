<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700" id="chart">
                {{--  <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />  --}}
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700" id="chart2">
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
        </div>
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700" id="chart3">
        </div>
    </div>
    {{--  Gráfico de pizza  --}}
    <script>
          const dados = @json($grafico1);
          var options = {
          series: dados.map(item => item.total),
          chart: {
          width: '100%',
          height: '100%',
          type: 'pie',
          foreColor: '#888888'
        },
        labels: dados.map(item => item.categoria),
        theme: {
          monochrome: {
            enabled: true,
          },
        },
        plotOptions: {
          pie: {
            dataLabels: {
              offset: -5,
            },
          },
        },
        grid: {
          padding: {
            top: 0,
            bottom: 0,
            left: 0,
            right: 0,
          },
        },
        dataLabels: {
          formatter(val, opts) {
            const name = opts.w.globals.labels[opts.seriesIndex]
            return [name, val.toFixed(1) + '%']
          },
        },
        legend: {
          show: false,
        },
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
      
    </script>
    {{-- Gráfico Mensal --}}
    <script>
      var options = {
          series: [{
          data: dados.map(item => item.total)
        }],
          chart: {
          width: '100%',
          height: '100%',
          type: 'bar',
          foreColor: '#888888',
          events: {
            click: function(chart, w, e) {
              // console.log(chart, w, e)
            }
          }
        },
        plotOptions: {
          bar: {
            columnWidth: '45%',
            distributed: true,
          }
        },
        dataLabels: {
          enabled: false
        },
        legend: {
          show: false
        },
        xaxis: {
          categories: dados.map(item => item.categoria),
          labels: {
            style: {
              colors: "#888888",
              fontSize: '12px'
            }
          }
        },
        tooltip: {
          enabled: false,
        }
        };

        var chart = new ApexCharts(document.querySelector("#chart2"), options);
        chart.render();
    </script>
    {{--  Gráfico Geral  --}}
    <script>
        const dados2 = @json($meses);
        const dados3 = @json($graficoMeses);
        var options = {
          series: dados3.map(item => ({
            name: item.categoria,
            data: item.total
          })),
          chart: {
          type: 'bar',
          width: '100%',
          height: '700px',
          foreColor: '#888888'
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '55%',
            borderRadius: 5,
            borderRadiusApplication: 'end',
          },
        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          show: false,
          width: 2,
          colors: ['transparent']
        },
        xaxis: {
          categories: dados2,
        },
        yaxis: {
          title: {
            text: '$'
          }
        },
        fill: {
          opacity: 1
        },
        tooltip: {
          enabled: false,
          y: {
            formatter: function (val) {
              return "$ " + val
            }
          }
        }
        };

        var chart = new ApexCharts(document.querySelector("#chart3"), options);
        chart.render();
    </script>
</x-layouts.app>
