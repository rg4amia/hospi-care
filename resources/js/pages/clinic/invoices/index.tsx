import { Head } from '@inertiajs/react';
import { ReceiptText } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type Invoice = {
    id: number;
    reference?: string;
    patientName?: string;
    status?: string;
};

type InvoicesIndexProps = {
    invoices: {
        data: Invoice[];
    };
    filters: Record<string, never>;
};

export default function InvoicesIndex({ invoices }: InvoicesIndexProps) {
    const invoiceItems = invoices.data;
    return (
        <>
            <Head title="Facturation & paiement" />
            <div className="grid gap-6">
                <PageHeader title="Facturation & paiement" description="Consultez les factures et les paiements associés." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Factures" value={invoiceItems.length} icon={ReceiptText} />
                </div>
                <Panel title="Factures" contentClassName="space-y-3">
                    {invoiceItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.reference ?? item.id}</p>
                            <p className="text-sm text-muted-foreground">{item.patientName ?? 'Patient'}</p>
                            <StatusBadge label={item.status ?? 'À payer'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
