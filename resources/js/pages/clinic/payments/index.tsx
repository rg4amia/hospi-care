import { Head } from '@inertiajs/react';
import { CreditCard } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type Payment = {
    id: number;
    reference?: string;
    amount?: string;
    status?: string;
};

type PaymentsIndexProps = {
    payments: {
        data: Payment[];
    };
    filters: Record<string, never>;
};

export default function PaymentsIndex({ payments }: PaymentsIndexProps) {
    const paymentItems = payments.data;
    return (
        <>
            <Head title="Paiements" />
            <div className="grid gap-6">
                <PageHeader title="Paiements" description="Suivez les paiements partiels et complets." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Paiements" value={paymentItems.length} icon={CreditCard} />
                </div>
                <Panel title="Paiements" contentClassName="space-y-3">
                    {paymentItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.reference ?? item.id}</p>
                            <p className="text-sm text-muted-foreground">{item.amount ?? '—'}</p>
                            <StatusBadge label={item.status ?? 'Reçu'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
