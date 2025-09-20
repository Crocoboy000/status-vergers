@extends('layouts.user_type.auth')

@section('content')

  <div class="row">
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Today's Money</p>
                <h5 class="font-weight-bolder mb-0">
                  $53,000
                  <span class="text-success text-sm font-weight-bolder">+55%</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Today's Users</p>
                <h5 class="font-weight-bolder mb-0">
                  2,300
                  <span class="text-success text-sm font-weight-bolder">+3%</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">New Clients</p>
                <h5 class="font-weight-bolder mb-0">
                  +3,462
                  <span class="text-primary text-sm font-weight-bolder">-2%</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow text-center rounded-md">
              <i class="ni ni-paper-diploma text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-sm-6">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Sales</p>
                <h5 class="font-weight-bolder mb-0">
                  $103,430
                  <span class="text-success text-sm font-weight-bolder">+5%</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>



  {{-- Table of Users And Status --}}
  <div class="row my-4">
    <div class="col-lg-8 col-md-6 mb-md-0 mb-4">
      <div class="card">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-lg-6 col-7">
              <h6>Status Des Vergers</h6>
            </div>
            <div class="col-lg-6 col-5 my-auto text-end">
              <div class="dropdown float-lg-end pe-4">
                <a class="cursor-pointer" id="dropdownTable" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fa fa-ellipsis-v text-secondary"></i>
                </a>
                <ul class="dropdown-menu px-2 py-3 ms-sm-n4 ms-n5" aria-labelledby="dropdownTable">
                  <li><a class="dropdown-item border-radius-md" href="javascript:;">Action</a></li>
                  <li><a class="dropdown-item border-radius-md" href="javascript:;">Another action</a></li>
                  <li><a class="dropdown-item border-radius-md" href="javascript:;">Something else here</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="card-body px-0 pb-2">
          <div class="table-responsive">
            <table class="table align-items-center mb-0">
<thead>
    <tr>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Refver</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Numver</th>
        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Dtver</th>
        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Codvar</th>
        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nomvar</th>
        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pdrec</th>
        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pdexp</th>
        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pdeca</th>
        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pdfre</th>
    </tr>
</thead>

              <tbody>
@foreach($statuses as $status)
        <tr>
            <td>
                <div class="d-flex px-2 py-1">
                    <div class="d-flex flex-column justify-content-center">
                        <h6 class="mb-0 text-sm">{{ $status->refver }}</h6>
                    </div>
                </div>
            </td>
            <td class="align-middle text-center text-sm">
                <span class="text-xs font-weight-bold">{{ $status->numver }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-xs font-weight-bold">{{ $status->dtver }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-xs font-weight-bold">{{ $status->codvar }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-xs font-weight-bold">{{ $status->nomvar }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-xs font-weight-bold">${{ number_format($status->pdrec, 2) }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-xs font-weight-bold">${{ number_format($status->pdexp, 2) }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-xs font-weight-bold">${{ number_format($status->pdeca, 2) }}</span>
            </td>
            <td class="align-middle text-center">
                <span class="text-xs font-weight-bold">${{ number_format($status->pdfre, 2) }}</span>
            </td>
        </tr>
        @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-6">
      <div class="card h-100">
<div class="card">
    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6>Filter Vergers</h6>
        @if($isFiltered== true)
            <a href="{{ route('dashboard') }}" class="btn bg-gradient-danger" title="Clear Filters" style="line-height: 1;">
                <i class="fas fa-times"></i> {{-- Using Font Awesome 'fa-times' icon --}}
            </a>
        @endif
    </div>
    <div class="card-body p-3">
        <form method="GET" action="{{ route('filter.vergers') }}">
            <div class="">
                <!-- Verger Name Select Input -->
                <div class="mb-3">
                    <label class="form-label">Verger Name (Refver) <span class="text-danger">*</span></label>
                    <select class="form-control outline-warning @error('refver') is-invalid @enderror" name="refver" required>
                        <option value="">Select a Verger</option>
                        @if(isset($userVergers) && $userVergers->isNotEmpty())
                            @foreach($userVergers as $verger)
                                <option value="{{ $verger->refver }}" {{ request('refver') == $verger->refver ? 'selected' : '' }}>
                                    {{ $verger->nomver . ' (' . $verger->refver . ')' }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('refver')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Date From -->
                <div class="mb-3">
                    <label class="form-label">Date From</label>
                    <input type="date" class="form-control @error('date_from') is-invalid @enderror" 
                           name="date_from" value="{{ request('date_from') }}">
                    @error('date_from')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Date To -->
                <div class="mb-3">
                    <label class="form-label">Date To</label>
                    <input type="date" class="form-control @error('date_to') is-invalid @enderror" 
                           name="date_to" value="{{ request('date_to') }}">
                    @error('date_to')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="mt-3 text-center">
                <button type="submit" class="btn bg-gradient-warning">Apply Filter</button>
                {{-- The old clear button has been moved to the card header and is conditional --}}
            </div>
        </form>
    </div>
</div>
    </div>
  </div>

@endsection
@push('dashboard')
  <script>
    window.onload = function() {
      var ctx = document.getElementById("chart-bars").getContext("2d");

      new Chart(ctx, {
        type: "bar",
        data: {
          labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
          datasets: [{
            label: "Sales",
            tension: 0.4,
            borderWidth: 0,
            borderRadius: 4,
            borderSkipped: false,
            backgroundColor: "#fff",
            data: [450, 200, 100, 220, 500, 100, 400, 230, 500],
            maxBarThickness: 6
          }, ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false,
            }
          },
          interaction: {
            intersect: false,
            mode: 'index',
          },
          scales: {
            y: {
              grid: {
                drawBorder: false,
                display: false,
                drawOnChartArea: false,
                drawTicks: false,
              },
              ticks: {
                suggestedMin: 0,
                suggestedMax: 500,
                beginAtZero: true,
                padding: 15,
                font: {
                  size: 14,
                  family: "Open Sans",
                  style: 'normal',
                  lineHeight: 2
                },
                color: "#fff"
              },
            },
            x: {
              grid: {
                drawBorder: false,
                display: false,
                drawOnChartArea: false,
                drawTicks: false
              },
              ticks: {
                display: false
              },
            },
          },
        },
      });


      var ctx2 = document.getElementById("chart-line").getContext("2d");

      var gradientStroke1 = ctx2.createLinearGradient(0, 230, 0, 50);

      gradientStroke1.addColorStop(1, 'rgba(203,12,159,0.2)');
      gradientStroke1.addColorStop(0.2, 'rgba(72,72,176,0.0)');
      gradientStroke1.addColorStop(0, 'rgba(203,12,159,0)'); //purple colors

      var gradientStroke2 = ctx2.createLinearGradient(0, 230, 0, 50);

      gradientStroke2.addColorStop(1, 'rgba(20,23,39,0.2)');
      gradientStroke2.addColorStop(0.2, 'rgba(72,72,176,0.0)');
      gradientStroke2.addColorStop(0, 'rgba(20,23,39,0)'); //purple colors

      new Chart(ctx2, {
        type: "line",
        data: {
          labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
          datasets: [{
              label: "Mobile apps",
              tension: 0.4,
              borderWidth: 0,
              pointRadius: 0,
              borderColor: "#cb0c9f",
              borderWidth: 3,
              backgroundColor: gradientStroke1,
              fill: true,
              data: [50, 40, 300, 220, 500, 250, 400, 230, 500],
              maxBarThickness: 6

            },
            {
              label: "Websites",
              tension: 0.4,
              borderWidth: 0,
              pointRadius: 0,
              borderColor: "#3A416F",
              borderWidth: 3,
              backgroundColor: gradientStroke2,
              fill: true,
              data: [30, 90, 40, 140, 290, 290, 340, 230, 400],
              maxBarThickness: 6
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false,
            }
          },
          interaction: {
            intersect: false,
            mode: 'index',
          },
          scales: {
            y: {
              grid: {
                drawBorder: false,
                display: true,
                drawOnChartArea: true,
                drawTicks: false,
                borderDash: [5, 5]
              },
              ticks: {
                display: true,
                padding: 10,
                color: '#b2b9bf',
                font: {
                  size: 11,
                  family: "Open Sans",
                  style: 'normal',
                  lineHeight: 2
                },
              }
            },
            x: {
              grid: {
                drawBorder: false,
                display: false,
                drawOnChartArea: false,
                drawTicks: false,
                borderDash: [5, 5]
              },
              ticks: {
                display: true,
                color: '#b2b9bf',
                padding: 20,
                font: {
                  size: 11,
                  family: "Open Sans",
                  style: 'normal',
                  lineHeight: 2
                },
              }
            },
          },
        },
      });
    }
  </script>
@endpush

