import { Head, Link } from '@inertiajs/react';
import { TicketPlus } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Button } from '@/components/ui/button';
import type { ClinicQueueIndexProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function QueueIndex({ tickets, stats }: ClinicQueueIndexProps) {
    const ticketItems = tickets.data;
    return (
        <>
            <Head title="File d’attente" />
            <div className="grid gap-6">
                <PageHeader
                    title="File d’attente"
                    description="Visualisez les tickets en attente, appelés et en cours."
                    actions={<Button asChild><Link href={clinicRoutes.queue.display()}>Nouveau ticket</Link></Button>}
                />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="En attente" value={stats.waiting} icon={TicketPlus} tone="orange" />
                    <StatCard label="Appelés" value={stats.called} icon={TicketPlus} tone="violet" />
                    <StatCard label="En cours" value={stats.inProgress} icon={TicketPlus} tone="blue" />
                    <StatCard label="Attente moyenne" value={stats.averageWait} icon={TicketPlus} tone="green" />
                </div>
                <Panel title="Tickets" contentClassName="overflow-x-auto">
                    <table className="w-full text-sm">
                        <thead><tr className="border-b text-left text-xs uppercase tracking-wide text-muted-foreground"><th className="px-3 py-3">Ticket</th><th className="px-3 py-3">Patient</th><th className="px-3 py-3">Service</th><th className="px-3 py-3">Arrivée</th><th className="px-3 py-3">Attente</th><th className="px-3 py-3">Statut</th></tr></thead>
                        <tbody>{ticketItems.map((ticket) => (<tr key={ticket.id} className="border-b last:border-b-0"><td className="px-3 py-4 font-medium text-foreground">{ticket.ticket}</td><td className="px-3 py-4 text-muted-foreground">{ticket.patientName}</td><td className="px-3 py-4 text-muted-foreground">{ticket.service}</td><td className="px-3 py-4 text-muted-foreground">{ticket.arrivalTime}</td><td className="px-3 py-4 text-muted-foreground">{ticket.waitingTime}</td><td className="px-3 py-4"><StatusBadge label={ticket.status} /></td></tr>))}</tbody>
                    </table>
                </Panel>
            </div>
        </>
    );
}
