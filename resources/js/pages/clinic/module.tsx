import { Head } from '@inertiajs/react';
import { Download, Plus, Printer, QrCode, Share2 } from 'lucide-react';
import { DataTable } from '@/components/clinic/data-table';
import { PageHeader } from '@/components/clinic/page-header';
import { PatientAvatar } from '@/components/clinic/patient-avatar';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Button } from '@/components/ui/button';
import { findClinicModule } from '@/lib/clinic-modules';
import type { ClinicModuleSlug } from '@/lib/clinic-modules';

function PatientCardPreview() {
    return (
        <section className="grid gap-5 rounded-2xl border bg-card p-6 shadow-sm shadow-primary/5 md:grid-cols-[auto_1fr_auto] md:items-center">
            <PatientAvatar name="KONE Awa" className="size-24 text-2xl" />
            <div className="grid gap-1 text-sm">
                <div className="flex items-center gap-2">
                    <h2 className="text-xl font-bold text-foreground">KONE Awa</h2>
                    <StatusBadge label="Actif" />
                </div>
                <p className="text-muted-foreground">N° patient : PAT-0001</p>
                <p className="text-muted-foreground">Née le : 12/03/1990</p>
                <p className="mt-2 text-xs text-muted-foreground">
                    Le QR code contient un jeton révocable, jamais de données
                    médicales.
                </p>
                <div className="mt-3 flex flex-wrap gap-2">
                    <Button variant="outline" size="sm">
                        <Download /> Télécharger
                    </Button>
                    <Button variant="outline" size="sm">
                        <Printer /> Imprimer
                    </Button>
                    <Button variant="outline" size="sm">
                        <Share2 /> Partager
                    </Button>
                </div>
            </div>
            <div className="flex size-32 items-center justify-center rounded-xl border-2 border-dashed border-primary/30 bg-secondary/50 text-primary">
                <QrCode className="size-20" />
            </div>
        </section>
    );
}

function QueueDisplay() {
    const services = [
        { label: 'Consultation', ticket: 'A042' },
        { label: 'Laboratoire', ticket: 'B017' },
        { label: 'Pharmacie', ticket: 'C023' },
    ];

    return (
        <section className="grid gap-4 md:grid-cols-[1fr_1fr_2fr]">
            <div className="rounded-2xl bg-primary p-6 text-center text-primary-foreground shadow-md shadow-primary/25">
                <p className="text-sm text-primary-foreground/80">Ticket en cours</p>
                <p className="mt-2 text-5xl font-bold">A042</p>
                <p className="mt-1 text-sm">Salle 1</p>
            </div>
            <div className="rounded-2xl border bg-card p-6 text-center">
                <p className="text-sm text-muted-foreground">Prochain patient</p>
                <p className="mt-2 text-4xl font-bold text-primary">A043</p>
                <p className="mt-1 text-sm text-muted-foreground">Temps d’attente : 12 min</p>
            </div>
            <div className="grid grid-cols-3 gap-3">
                {services.map((service) => (
                    <div key={service.label} className="rounded-2xl border bg-secondary/40 p-4 text-center">
                        <p className="text-xs text-muted-foreground">{service.label}</p>
                        <p className="mt-2 text-2xl font-bold text-foreground">{service.ticket}</p>
                    </div>
                ))}
            </div>
        </section>
    );
}

export default function ClinicModulePage({ module: slug }: { module: ClinicModuleSlug }) {
    const module = findClinicModule(slug);

    if (!module) {
        return null;
    }

    return (
        <>
            <Head title={module.title} />
            <div className="grid gap-5">
                <PageHeader
                    title={module.title}
                    description={module.description}
                    actions={
                        <Button>
                            <Plus /> {module.actionLabel}
                        </Button>
                    }
                />
                {slug === 'patient-card' && <PatientCardPreview />}
                {slug === 'queue' && <QueueDisplay />}
                <DataTable columns={module.columns} rows={module.rows} />
            </div>
        </>
    );
}
