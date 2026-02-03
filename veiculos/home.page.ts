import { Component } from '@angular/core';
import { IonicModule } from '@ionic/angular';//<---- ESSA LINHA
//import { IonHeader, IonToolbar, IonTitle, IonContent } from '@ionic/angular/standalone';
import { HttpClient, HttpClientModule } from '@angular/common/http';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-home',
  templateUrl: 'home.page.html',
  styleUrls: ['home.page.scss'],
  //imports: [IonHeader, IonToolbar, IonTitle, IonContent],
  imports: [CommonModule,IonicModule,HttpClientModule,],
})

export class HomePage {
  
  
lista: any = [];

  constructor(public http: HttpClient) { 
      this.escreveDados();
   } 


  escreveDados(){
       this.http.get("http://localhost/veiculos/jsonLeitura.php").subscribe( data => {
        this.lista = data;
        //console.log(data); 
        } )
  }



}
