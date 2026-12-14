import { Head } from '@inertiajs/react';
import { Panel } from '@/components/clinic/panel';
import { PatientAvatar } from '@/components/clinic/patient-avatar';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
import type { ClinicQueueDisplayProps } from '@/types/clinic';
import { Ticket } from 'lucide-react';

export default function QueueDisplay({ current, next, serviceName }: ClinicQueueDisplayProps) {
    return (
        <>
            <Head title={`Affichage file - ${serviceName}`} />
            <div className="grid gap-6">
                <div className="grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
                    <Panel title={serviceName} description="Ticket actuellement appelé" contentClassName="space-y-5">
                        {current ? (
                            <div className="flex items-center gap-4 rounded-2xl border bg-secondary/30 p-5">
                                <PatientAvatar name={current.patientName} className="size-16 text-base" />
                                <div className="min-w-0">
                                    <p className="text-3xl font-bold tracking-tight text-foreground">{current.ticket}</p>
                                    <p className="mt-1 font-semibold text-foreground">{current.patientName}</p>
                                    <p className="text-sm text-muted-foreground">{current.service} · {current.waitingTime}</p>
                                    <div className="mt-3"><StatusBadge label={current.status} /></div>
                                </div>
                            </div>
                        ) : (
                            <p className="text-sm text-muted-foreground">Aucun patient n’est actuellement appelé.</p>
                        )}
                    </Panel>
                    <StatCard label="Tickets à l’écran" value={next.length} icon={Ticket} tone="violet" />
                </div>

                <Panel title="Prochains tickets" contentClassName="space-y-3">
                    {next.map((ticket) => (
                        <div key={ticket.id} className="flex items-center justify-between gap-3 rounded-xl border p-4">
                            <div>
                                <p className="font-semibold text-foreground">{ticket.ticket} — {ticket.patientName}</p>
                                <p className="text-sm text-muted-foreground">{ticket.service} · {ticket.arrivalTime}</p>
                            </div>
                            <StatusBadge label={ticket.status} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
