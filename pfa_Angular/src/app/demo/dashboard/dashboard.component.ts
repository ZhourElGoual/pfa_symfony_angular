import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { NgApexchartsModule } from 'ng-apexcharts';
import { DashboardService } from '../../services/dashboard';

@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [CommonModule, NgApexchartsModule],
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.scss']
})
export class DashboardComponent implements OnInit {
  data: any;

  rolesChart: any;
  totalsChart: any;
  clientsChart: any;

  constructor(private dashboardService: DashboardService) {}

  ngOnInit(): void {
    this.dashboardService.getDashboard().subscribe(res => {
      this.data = res;

      this.rolesChart = {
        series: res.rolesStats.map((r:any) => r.total),
        chart: { type: 'pie', height: 300 },
        labels: res.rolesStats.map((r:any) => r.role)
      };

      this.totalsChart = {
        series: [{ data: [res.totalUsers, res.totalClients] }],
        chart: { type: 'bar', height: 300 },
        xaxis: { categories: ['Utilisateurs', 'Clients'] }
      };

      this.clientsChart = {
        series: [{ data: res.clientsByMonth.map((c:any) => c.total) }],
        chart: { type: 'bar', height: 300 },
        xaxis: { categories: res.clientsByMonth.map((c:any) => c.month) }
      };
    });
  }
}
