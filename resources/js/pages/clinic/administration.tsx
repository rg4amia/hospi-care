import { Head, Link } from '@inertiajs/react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type OpeningHour = {
    day: string;
    opening_time: string;
    closing_time: string;
    is_closed: boolean;
};

type Holiday = {
    date: string;
    label: string;
};

type FacilityAdministrationProps = {
    facility: {
        id: number;
        name: string;
        code: string;
        opening_hours: OpeningHour[];
        holidays: Holiday[];
    };
};

const weekDays = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

export default function Administration({ facility }: FacilityAdministrationProps) {
    const openingHours = weekDays.map((day) => {
        const existing = facility.opening_hours.find((item) => item.day === day);

        return (
            existing ?? {
                day,
                opening_time: '08:00',
                closing_time: '17:00',
                is_closed: day === 'Dimanche',
            }
        );
    });

    const holidaysText = facility.holidays
        .map((holiday) => `${holiday.date} | ${holiday.label}`)
        .join('\n');

    return (
        <>
            <Head title="Administration" />

            <section className="space-y-6 p-4 md:p-6">
                <PageHeader
                    title="Administration"
                    description={`Configurer les horaires d'ouverture et les jours fériés de ${facility.name} (${facility.code}).`}
                    actions={
                        <Button variant="outline" asChild>
                            <Link href="/clinic/notifications">Voir les notifications</Link>
                        </Button>
                    }
                />

                <form action={`/clinic/administration/${facility.id}`} method="post" className="space-y-6">
                    <input type="hidden" name="_method" value="PUT" />
                    <input type="hidden" name="name" value={facility.name} />
                    <input type="hidden" name="code" value={facility.code} />

                    <Panel
                        title="Horaires d'ouverture"
                        description="Renseignez les plages standards par jour de la semaine."
                        action={
                            <Button type="submit">Enregistrer</Button>
                        }
                    >
                        <div className="grid gap-4 md:grid-cols-2">
                            {openingHours.map((item, index) => (
                                <div key={item.day} className="space-y-3 rounded-xl border p-4">
                                    <div className="flex items-center justify-between gap-3">
                                        <Label htmlFor={`opening_hours.${index}.day`}>{item.day}</Label>
                                        <span className="text-xs text-muted-foreground">
                                            {item.is_closed ? 'Fermé' : 'Ouvert'}
                                        </span>
                                    </div>
                                    <input type="hidden" name={`opening_hours[${index}][day]`} value={item.day} />
                                    <div className="grid gap-3 sm:grid-cols-2">
                                        <div className="space-y-2">
                                            <Label htmlFor={`opening_hours.${index}.opening_time`}>Ouverture</Label>
                                            <Input
                                                id={`opening_hours.${index}.opening_time`}
                                                name={`opening_hours[${index}][opening_time]`}
                                                type="time"
                                                defaultValue={item.opening_time}
                                            />
                                        </div>
                                        <div className="space-y-2">
                                            <Label htmlFor={`opening_hours.${index}.closing_time`}>Fermeture</Label>
                                            <Input
                                                id={`opening_hours.${index}.closing_time`}
                                                name={`opening_hours[${index}][closing_time]`}
                                                type="time"
                                                defaultValue={item.closing_time}
                                            />
                                        </div>
                                    </div>
                                    <label className="flex items-center gap-2 text-sm text-muted-foreground">
                                        <input
                                            name={`opening_hours[${index}][is_closed]`}
                                            type="checkbox"
                                            defaultChecked={item.is_closed}
                                            value="1"
                                        />
                                        Fermé ce jour-là
                                    </label>
                                </div>
                            ))}
                        </div>
                    </Panel>

                    <Panel
                        title="Jours fériés"
                        description="Listez les dates à exclure du planning standard."
                    >
                        <div className="space-y-2">
                            <Label htmlFor="holidays_text">Dates et libellés</Label>
                            <textarea
                                id="holidays_text"
                                name="holidays_text"
                                defaultValue={holidaysText}
                                placeholder="2026-01-01 | Jour de l'an"
                                rows={4}
                                className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive min-h-24 w-full rounded-md border bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50"
                            />
                            <p className="text-xs text-muted-foreground">
                                Une ligne par jour férié, au format date | libellé.
                            </p>
                        </div>
                    </Panel>
                </form>
            </section>
        </>
    );
}
