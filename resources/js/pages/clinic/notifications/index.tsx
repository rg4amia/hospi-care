import { Head } from '@inertiajs/react';
import { Bell } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type Notification = {
    id: number;
    title?: string;
    message?: string;
    readAt?: string | null;
};

type NotificationsIndexProps = {
    notifications: {
        data: Notification[];
    };
    filters: Record<string, never>;
};

export default function NotificationsIndex({ notifications }: NotificationsIndexProps) {
    const notificationItems = notifications.data;
    return (
        <>
            <Head title="Notifications" />
            <div className="grid gap-6">
                <PageHeader title="Notifications" description="Consultez les alertes et rappels récents." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Notifications" value={notificationItems.length} icon={Bell} />
                </div>
                <Panel title="Notifications" contentClassName="space-y-3">
                    {notificationItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.title ?? item.message ?? 'Notification'}</p>
                            <p className="text-sm text-muted-foreground">{item.message ?? '—'}</p>
                            <StatusBadge label={item.readAt ? 'Lue' : 'Non lue'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
