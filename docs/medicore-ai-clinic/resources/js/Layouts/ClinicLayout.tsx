import React, { useMemo, useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import {
  Activity, Bell, CalendarDays, ClipboardList, CreditCard, FlaskConical, Gauge, HeartPulse,
  Home, Hospital, LayoutDashboard, Menu, MessageSquare, Pill, Search, Settings, ShieldCheck,
  Stethoscope, Users, Video, Wallet, X, FileText, BedDouble, MapPin, BarChart3, UserRound,
  ClipboardCheck, Package, ChevronDown, Plus
} from 'lucide-react';

const nav = [
  { label:'Vue générale', href:'/clinic/dashboard', icon:LayoutDashboard, group:'PRINCIPAL' },
  { label:'Patients', href:'/clinic/patients', icon:Users, group:'PRINCIPAL' },
  { label:'Carte patient QR', href:'/clinic/patient-card', icon:ShieldCheck, group:'PRINCIPAL' },
  { label:'Admissions', href:'/clinic/admissions', icon:ClipboardCheck, group:'PARCOURS PATIENT' },
  { label:'Rendez-vous', href:'/clinic/appointments', icon:CalendarDays, group:'PARCOURS PATIENT' },
  { label:'File d’attente', href:'/clinic/queue', icon:Gauge, group:'PARCOURS PATIENT' },
  { label:'Médecins & planning', href:'/clinic/doctors', icon:Stethoscope, group:'PARCOURS PATIENT' },
  { label:'Consultations', href:'/clinic/consultations', icon:HeartPulse, group:'SOINS' },
  { label:'Dossiers médicaux', href:'/clinic/medical-records', icon:FileText, group:'SOINS' },
  { label:'Laboratoire & imagerie', href:'/clinic/laboratory', icon:FlaskConical, group:'SOINS' },
  { label:'Ordonnances', href:'/clinic/prescriptions', icon:ClipboardList, group:'SOINS' },
  { label:'Pharmacie & stocks', href:'/clinic/pharmacy', icon:Pill, group:'SOINS' },
  { label:'Hospitalisation & lits', href:'/clinic/hospitalization', icon:BedDouble, group:'SOINS' },
  { label:'Soins infirmiers', href:'/clinic/nursing', icon:Activity, group:'SOINS' },
  { label:'Téléconsultation', href:'/clinic/telemedicine', icon:Video, group:'À DISTANCE' },
  { label:'Visites à domicile', href:'/clinic/home-visits', icon:MapPin, group:'À DISTANCE' },
  { label:'Portail patient', href:'/clinic/patient-portal', icon:UserRound, group:'À DISTANCE' },
  { label:'Facturation & caisse', href:'/clinic/billing', icon:Wallet, group:'GESTION' },
  { label:'Assurances', href:'/clinic/insurance', icon:CreditCard, group:'GESTION' },
  { label:'Statistiques', href:'/clinic/analytics', icon:BarChart3, group:'GESTION' },
  { label:'Administration', href:'/clinic/administration', icon:Settings, group:'SYSTÈME' },
  { label:'Notifications', href:'/clinic/notifications', icon:Bell, group:'SYSTÈME' },
];

export default function ClinicLayout({ title, subtitle, children }: { title:string; subtitle?:string; children:React.ReactNode }) {
  const page = usePage();
  const current = page.url.split('?')[0];
  const [mobileOpen,setMobileOpen] = useState(false);
  const groups = useMemo(() => [...new Set(nav.map(n=>n.group))],[]);
  const sidebar = <aside className="flex h-full flex-col bg-white">
    <div className="flex h-[72px] items-center gap-3 border-b border-slate-100 px-5">
      <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white"><HeartPulse size={23}/></div>
      <div><div className="text-[17px] font-extrabold tracking-tight text-slate-900">MediCore <span className="text-blue-600">AI</span></div><div className="text-[10px] font-semibold text-slate-400">GESTION CLINIQUE INTELLIGENTE</div></div>
    </div>
    <nav className="flex-1 overflow-y-auto px-3 py-4">
      {groups.map(group=><div key={group} className="mb-4">
        <p className="mb-2 px-3 text-[9px] font-extrabold tracking-[.14em] text-slate-400">{group}</p>
        {nav.filter(n=>n.group===group).map(item=>{
          const Icon=item.icon; const active=current===item.href || (item.href!='/clinic/dashboard' && current.startsWith(item.href));
          return <Link key={item.href} href={item.href} onClick={()=>setMobileOpen(false)} className={`sidebar-link mb-1 ${active?'active':''}`}><Icon size={16}/><span>{item.label}</span></Link>;
        })}
      </div>)}
    </nav>
    <div className="border-t border-slate-100 p-4">
      <div className="rounded-xl bg-blue-50 p-3"><div className="flex items-center gap-2 text-xs font-bold text-blue-800"><HeartPulse size={15}/> Assistance MediCore</div><p className="mt-1 text-[11px] leading-4 text-blue-700/70">Centre d’aide et support de votre établissement.</p></div>
      <div className="mt-3 flex items-center gap-2"><div className="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-xs font-bold text-blue-700">DM</div><div className="min-w-0 flex-1"><p className="truncate text-xs font-bold text-slate-700">Dr. Rohan Mehta</p><p className="text-[10px] text-slate-400">Administrateur clinique</p></div><ChevronDown size={15} className="text-slate-400"/></div>
    </div>
  </aside>;
  return <div className="min-h-screen bg-[#f5f9fd]">
    <div className="fixed inset-y-0 left-0 z-40 hidden w-[248px] border-r border-slate-100 xl:block">{sidebar}</div>
    {mobileOpen && <div className="fixed inset-0 z-50 xl:hidden"><div className="absolute inset-0 bg-slate-900/30" onClick={()=>setMobileOpen(false)}/><div className="relative h-full w-[280px] shadow-2xl">{sidebar}</div></div>}
    <div className="xl:pl-[248px]">
      <header className="sticky top-0 z-30 flex h-[72px] items-center gap-3 border-b border-slate-100 bg-white/95 px-4 backdrop-blur md:px-7">
        <button className="btn btn-ghost xl:hidden" onClick={()=>setMobileOpen(true)}><Menu size={19}/></button>
        <div className="relative hidden max-w-[440px] flex-1 md:block"><Search size={16} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"/><input className="field pl-9 text-xs" placeholder="Rechercher un patient, rendez-vous, rapport..."/></div>
        <div className="ml-auto flex items-center gap-2"><button className="btn btn-soft"><Plus size={16}/> Nouveau</button><button className="relative btn btn-ghost"><Bell size={18}/><span className="absolute right-1 top-1 h-2 w-2 rounded-full bg-rose-500"/></button><div className="ml-2 hidden items-center gap-2 sm:flex"><div className="h-9 w-9 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-xs font-bold text-blue-700">DM</div><div><p className="text-xs font-bold text-slate-700">Dr. Rohan Mehta</p><p className="text-[10px] text-slate-400">Cardiologue</p></div></div></div>
      </header>
      <main className="mx-auto max-w-[1600px] p-4 md:p-7">
        <div className="mb-6"><p className="text-xs font-semibold text-blue-600">MediCore AI / Espace clinique</p><h1 className="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">{title}</h1>{subtitle && <p className="mt-1 text-sm text-slate-500">{subtitle}</p>}</div>
        {children}
        <footer className="mt-10 border-t border-slate-200 py-5 text-center text-[11px] text-slate-400">© {new Date().getFullYear()} MediCore AI · Gestion clinique & hospitalière · Prototype fonctionnel</footer>
      </main>
    </div>
  </div>;
}
