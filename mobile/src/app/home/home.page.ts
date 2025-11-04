import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { FormsModule } from '@angular/forms';
import { MatchesService, Match } from '../services/matches.service';

@Component({
  selector: 'app-home',
  templateUrl: './home.page.html',
  styleUrls: ['./home.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule, FormsModule],
})
export class HomePage implements OnInit {
  matches: Match[] = [];
  loading = false;
  errorMsg = '';

  constructor(private matchesSvc: MatchesService) {}

  ngOnInit() {
    this.loadMatches();
  }

  loadMatches() {
    this.loading = true;
    this.errorMsg = '';
    this.matchesSvc.getMatches().subscribe({
      next: (data: Match[]) => {
        this.matches = data.map((m: Match) => ({
          ...m,
          home_goals: m.home_goals ?? 0,
          away_goals: m.away_goals ?? 0,
        }));
        this.loading = false;
      },
      error: () => {
        this.errorMsg = 'No se pudo cargar la lista de partidos.';
        this.loading = false;
      },
    });
  }

  actualizar(m: Match) {
    const home = Number(m.home_goals ?? 0);
    const away = Number(m.away_goals ?? 0);

    this.matchesSvc.reportResult(m.id, home, away).subscribe({
      next: () => this.loadMatches(),
      error: () => (this.errorMsg = 'No se pudo actualizar el resultado.'),
    });
  }
}
