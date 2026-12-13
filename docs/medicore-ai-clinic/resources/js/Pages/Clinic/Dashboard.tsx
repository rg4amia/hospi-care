import React from 'react';
import ClinicLayout from '../../Layouts/ClinicLayout';
import StatCard from '../../Components/StatCard';
import { Users, CalendarDays, FileText, FlaskConical, AlertTriangle, ArrowUpRight, Clock3, Activity, Plus } from 'lucide-react';

const appointments = [
 ['09:30','KONE Awa','Consultation générale','Confirmé'],
 ['10:15','DIOP Moussa','Cardiologie','Confirmé'],
 ['11:00','TRAORE Fatou','Résultat ECG','En attente'],
 ['12:00','KOUAME Jean','Consultation','Confirmé'],
 ['14:00','SILUE Mariam','Contrôle','En attente'],
];
export default function Dashboard() {
 return <ClinicLayout title="Tableau de bord" subtitle="Bonjour Dr. Mehta, voici l’activité de votre clinique aujourd’hui.">
  <div className="grid gap-4 sm:grid-cols-2 2xl:grid-cols-5">
   <StatCard label="Patients aujourd’hui" value="42" note="+12 % par rapport à hier" icon={Users}/>
   <StatCard label="Rendez-vous" value="28" note="5 encore à confirmer" icon={CalendarDays} tone="green"/>
   <StatCard label="Ordonnances en attente" value="18" note="À traiter par la pharmacie" icon={FileText} tone="orange"/>
   <StatCard label="Résultats à valider" value="26" note="Laboratoire & imagerie" icon={FlaskConical} tone="violet"/>
   <StatCard label="Alertes urgentes" value="3" note="Nécessitent une vérification" icon={AlertTriangle} tone="red"/>
  </div>
  <div className="mt-5 grid gap-5 2xl:grid-cols-[1.35fr_1fr_.9fr]">
   <section className="card p-5">
    <div className="flex items-center justify-between"><div><h2 className="font-bold text-slate-800">Rendez-vous du jour</h2><p className="mt-1 text-xs text-slate-400">Planning des consultations</p></div><button className="btn btn-primary"><Plus size={15}/> Ajouter</button></div>
    <div className="mt-4 space-y-2">{appointments.map((a,i)=><div key={a[0]} className="flex items-center gap-3 rounded-xl border border-slate-100 p-3"><div className="w-14 text-xs font-bold text-blue-700">{a[0]}</div><div className="h-9 w-9 rounded-full bg-blue-50 flex items-center justify-center text-xs font-bold text-blue-700">{a[1].split(' ').map(x=>x[0]).join('')}</div><div className="min-w-0 flex-1"><p className="text-sm font-bold text-slate-700">{a[1]}</p><p className="text-xs text-slate-400">{a[2]}</p></div><span className={`badge ${a[3]==='Confirmé'?'badge-green':'badge-orange'}`}>{a[3]}</span></div>)}</div>
    <button className="btn btn-soft mt-4 w-full">Voir le planning complet <ArrowUpRight size={14}/></button>
   </section>
   <section className="card p-5">
    <h2 className="font-bold text-slate-800">État de la file d’attente</h2><p className="mt-1 text-xs text-slate-400">Répartition des patients présents</p>
    <div className="mx-auto my-7 flex h-40 w-40 items-center justify-center rounded-full" style={{background:'conic-gradient(#1685e8 0 38%, #23b69b 38% 70%, #9bdcc8 70% 91%, #f2a46c 91% 100%)'}}><div className="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white"><b className="text-3xl text-slate-800">42</b><span className="text-[11px] text-slate-400">Patients</span></div></div>
    <div className="space-y-3 text-xs">{[['En attente','14','#1685e8'],['En consultation','16','#23b69b'],['Terminés','10','#9bdcc8'],['Absents','2','#f2a46c']].map(x=><div className="flex items-center justify-between" key={x[0]}><span className="flex items-center gap-2 text-slate-500"><i className="h-2.5 w-2.5 rounded-full" style={{background:x[2]}}/>{x[0]}</span><b className="text-slate-700">{x[1]}</b></div>)}</div>
   </section>
   <section className="card p-5">
    <h2 className="font-bold text-slate-800">Raccourcis</h2><p className="mt-1 text-xs text-slate-400">Actions fréquentes</p>
    <div className="mt-4 grid grid-cols-2 gap-3">{[['Nouveau patient','/clinic/patients'],['Rendez-vous','/clinic/appointments'],['Admission','/clinic/admissions'],['Consultation','/clinic/consultations'],['Ordonnance','/clinic/prescriptions'],['Encaissement','/clinic/billing']].map(x=><a key={x[0]} href={x[1]} className="rounded-xl border border-slate-100 p-3 text-center text-xs font-semibold text-slate-600 hover:border-blue-200 hover:bg-blue-50">{x[0]}</a>)}</div>
    <div className="mt-5 rounded-xl bg-blue-50 p-4"><div className="flex items-center gap-2 text-sm font-bold text-blue-800"><Activity size={16}/> Assistant clinique IA</div><p className="mt-2 text-xs leading-5 text-blue-700/80">Synthèse et aide à l’organisation des tâches, sous validation des professionnels de santé.</p><button className="btn btn-primary mt-3 w-full">Ouvrir l’assistant</button></div>
   </section>
  </div>
  <div className="mt-5 grid gap-5 lg:grid-cols-2">
   <section className="card p-5"><div className="flex items-center justify-between"><h2 className="font-bold text-slate-800">Activité de la clinique</h2><span className="badge badge-blue">7 derniers jours</span></div><div className="mt-6 flex h-44 items-end gap-3 border-b border-l border-slate-100 px-3">{[42,58,49,76,64,88,72].map((h,i)=><div key={i} className="flex flex-1 flex-col items-center gap-2"><div className="w-full rounded-t-md bg-blue-500/80" style={{height:`${h}%`}}/><span className="text-[10px] text-slate-400">{['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'][i]}</span></div>)}</div></section>
   <section className="card p-5"><h2 className="font-bold text-slate-800">Alertes & tâches prioritaires</h2><div className="mt-4 space-y-3">{[['Résultats biologiques à valider','Laboratoire','badge-orange'],['Prescriptions en attente','Pharmacie','badge-blue'],['Contrôles à programmer','Suivi patient','badge-green']].map(a=><div key={a[0]} className="flex items-center justify-between rounded-xl bg-slate-50 p-3"><div><p className="text-sm font-semibold text-slate-700">{a[0]}</p><p className="text-xs text-slate-400">{a[1]}</p></div><span className={`badge ${a[2]}`}>À traiter</span></div>)}</div></section>
  </div>
 </ClinicLayout>;
}
