import React from 'react';
export default function StatCard({ label, value, note, icon: Icon, tone='blue' }: any) {
  const tones: Record<string,string> = { blue:'bg-blue-50 text-blue-600', green:'bg-emerald-50 text-emerald-600', orange:'bg-amber-50 text-amber-600', red:'bg-rose-50 text-rose-600', violet:'bg-violet-50 text-violet-600' };
  return <div className="card p-4">
    <div className="flex items-start justify-between">
      <div><p className="text-xs font-semibold text-slate-500">{label}</p><p className="mt-2 text-2xl font-extrabold tracking-tight text-slate-800">{value}</p></div>
      <div className={`rounded-xl p-3 ${tones[tone] || tones.blue}`}><Icon size={19}/></div>
    </div>
    {note && <p className="mt-2 text-[11px] text-slate-400">{note}</p>}
  </div>;
}
