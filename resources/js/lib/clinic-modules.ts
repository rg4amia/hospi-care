import type { InertiaLinkProps } from '@inertiajs/react';
import type { LucideIcon } from 'lucide-react';
import {
    administration,
    analytics,
    appointments,
    billing,
    consultations,
    homeVisits,
    hospitalization,
    laboratory,
    notifications,
    patientCard,
    patientPortal,
    patients,
    prescriptions,
    queue,
    telemedicine,
} from '@/routes/clinic';
import {
    BarChart3,
    BedDouble,
    Bell,
    CalendarDays,
    ClipboardList,
    FlaskConical,
    HeartPulse,
    MapPin,
    QrCode,
    ReceiptText,
    ShieldCheck,
    Ticket,
    UserRound,
    Users,
    Video,
} from 'lucide-react';

export type ClinicModuleSlug =
    | 'patients'
    | 'patient-card'
    | 'appointments'
    | 'queue'
    | 'consultations'
    | 'laboratory'
    | 'prescriptions'
    | 'hospitalization'
    | 'telemedicine'
    | 'home-visits'
    | 'billing'
    | 'patient-portal'
    | 'analytics'
    | 'administration'
    | 'notifications'
    | 'pharmacy';

export type ClinicNavGroup = 'Principal' | 'Soins' | 'Gestion' | 'Système';

export type ClinicModule = {
    slug: ClinicModuleSlug;
    label: string;
    title: string;
    description: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon: LucideIcon;
    group: ClinicNavGroup;
    actionLabel: string;
    columns: string[];
    rows: string[][];
};

/**
 * Demo configuration of every clinical module, used by the sidebar and the
 * generic module page until each module is backed by real data.
 */
export const clinicModules: ClinicModule[] = [
    {
        slug: 'patients',
        href: patients(),
        label: 'Patients',
        title: 'Gestion des patients',
        description: 'Dossiers administratifs et identité des patients.',
        icon: Users,
        group: 'Principal',
        actionLabel: 'Nouveau patient',
        columns: ['N° patient', 'Nom & prénoms', 'Téléphone', 'Naissance', 'Statut'],
        rows: [
            ['PAT-0001', 'KONE Awa', '07 56 12 34 56', '12/03/1990', 'Actif'],
            ['PAT-0002', 'DIOP Moussa', '07 09 12 34 56', '04/11/1985', 'Actif'],
            ['PAT-0003', 'TRAORE Fatou', '05 56 78 90 12', '23/06/1998', 'Actif'],
            ['PAT-0004', 'KOUAME Jean', '01 01 22 33 44', '19/01/1976', 'À vérifier'],
            ['PAT-0005', 'SILUE Mariam', '07 42 56 78 90', '02/09/2001', 'Actif'],
        ],
    },
    {
        slug: 'patient-card',
        href: patientCard(),
        label: 'Carte patient QR',
        title: 'Carte patient QR Code',
        description: 'Émission et vérification des cartes patient.',
        icon: QrCode,
        group: 'Principal',
        actionLabel: 'Créer une carte',
        columns: ['N° patient', 'Patient', 'Carte', 'Valide jusqu’au', 'Statut'],
        rows: [
            ['PAT-0001', 'KONE Awa', 'QR-0001', '31/12/2027', 'Active'],
            ['PAT-0002', 'DIOP Moussa', 'QR-0002', '31/12/2027', 'Active'],
            ['PAT-0003', 'TRAORE Fatou', 'QR-0003', '30/06/2026', 'Révoquée'],
        ],
    },
    {
        slug: 'appointments',
        href: appointments(),
        label: 'Rendez-vous',
        title: 'Rendez-vous en ligne',
        description: 'Réservation, confirmation et reprogrammation.',
        icon: CalendarDays,
        group: 'Principal',
        actionLabel: 'Nouveau rendez-vous',
        columns: ['Référence', 'Patient', 'Médecin', 'Spécialité', 'Créneau', 'Statut'],
        rows: [
            ['RDV-001', 'KONE Awa', 'Dr. Mehta', 'Cardiologie', '16/06 09:00', 'Confirmé'],
            ['RDV-002', 'DIOP Moussa', 'Dr. Koné', 'Médecine générale', '16/06 10:00', 'Confirmé'],
            ['RDV-003', 'TRAORE Fatou', 'Dr. Diarra', 'Pédiatrie', '16/06 11:00', 'En attente'],
        ],
    },
    {
        slug: 'queue',
        href: queue(),
        label: 'Tickets & file d’attente',
        title: 'Tickets & file d’attente',
        description: 'Appel des patients et suivi des files par service.',
        icon: Ticket,
        group: 'Principal',
        actionLabel: 'Émettre un ticket',
        columns: ['Ticket', 'Patient', 'Service', 'Arrivée', 'Attente', 'Statut'],
        rows: [
            ['A042', 'KONE Awa', 'Consultation', '09:02', '12 min', 'En cours'],
            ['B017', 'DIOP Moussa', 'Laboratoire', '09:05', '8 min', 'Appelé'],
            ['C023', 'TRAORE Fatou', 'Pharmacie', '09:11', '5 min', 'En attente'],
        ],
    },
    {
        slug: 'consultations',
        href: consultations(),
        label: 'Consultations',
        title: 'Consultation médicale',
        description: 'Motif, constantes, diagnostic et prescription.',
        icon: HeartPulse,
        group: 'Soins',
        actionLabel: 'Nouvelle consultation',
        columns: ['Référence', 'Patient', 'Médecin', 'Motif', 'Date', 'Statut'],
        rows: [
            ['CONS-045', 'KONE Awa', 'Dr. Mehta', 'Fièvre et toux', '16/06/2026', 'En cours'],
            ['CONS-044', 'DIOP Moussa', 'Dr. Koné', 'Contrôle', '16/06/2026', 'Terminée'],
            ['CONS-043', 'TRAORE Fatou', 'Dr. Diarra', 'Suivi', '15/06/2026', 'Terminée'],
        ],
    },
    {
        slug: 'laboratory',
        href: laboratory(),
        label: 'Laboratoire & imagerie',
        title: 'Laboratoire & imagerie',
        description: 'Demandes d’examens, résultats et validation.',
        icon: FlaskConical,
        group: 'Soins',
        actionLabel: 'Nouvelle demande',
        columns: ['Référence', 'Patient', 'Examen', 'Prescripteur', 'Statut'],
        rows: [
            ['LAB-0045', 'KONE Awa', 'NFS', 'Dr. Mehta', 'En cours'],
            ['LAB-0044', 'DIOP Moussa', 'Glycémie', 'Dr. Koné', 'Validé'],
            ['LAB-0043', 'TRAORE Fatou', 'Radiographie', 'Dr. Diarra', 'En cours'],
            ['LAB-0042', 'KOUAME Jean', 'Échographie', 'Dr. Mehta', 'Validé'],
        ],
    },
    {
        slug: 'prescriptions',
        href: prescriptions(),
        label: 'Ordonnances & pharmacie',
        title: 'Ordonnances & pharmacie',
        description: 'Ordonnances, délivrance et stock de médicaments.',
        icon: ClipboardList,
        group: 'Soins',
        actionLabel: 'Nouvelle ordonnance',
        columns: ['Référence', 'Patient', 'Prescripteur', 'Médicaments', 'Statut'],
        rows: [
            ['ORD-2025-001', 'KONE Awa', 'Dr. Mehta', '3', 'Validée'],
            ['ORD-2025-002', 'DIOP Moussa', 'Dr. Koné', '2', 'À délivrer'],
            ['ORD-2025-003', 'TRAORE Fatou', 'Dr. Diarra', '1', 'Délivrée'],
        ],
    },
    {
        slug: 'pharmacy',
        href: prescriptions(),
        label: 'Pharmacie & stock',
        title: 'Pharmacie & stock',
        description: 'Médicaments, lots, péremptions et délivrance.',
        icon: ClipboardList,
        group: 'Soins',
        actionLabel: 'Nouveau médicament',
        columns: ['Médicament', 'Lot', 'Stock', 'Péremption', 'Alerte'],
        rows: [
            ['Amoxicilline 500 mg', 'LOT-12045', '42', '06/2027', 'Bas'],
            ['Paracétamol 1 g', 'LOT-12211', '128', '11/2026', 'OK'],
            ['Ibuprofène 400 mg', 'LOT-11987', '9', '02/2026', 'Critique'],
        ],
    },
    {
        slug: 'hospitalization',
        href: hospitalization(),
        label: 'Hospitalisation',
        title: 'Hospitalisation',
        description: 'Admissions, chambres et occupation des lits.',
        icon: BedDouble,
        group: 'Soins',
        actionLabel: 'Nouvelle admission',
        columns: ['Patient', 'Service', 'Chambre', 'Admission', 'Statut'],
        rows: [
            ['KONE Awa', 'Médecine', '101', '15/06/2026', 'Hospitalisé'],
            ['DIOP Moussa', 'Cardiologie', '102', '15/06/2026', 'Hospitalisé'],
            ['TRAORE Fatou', 'Pédiatrie', '103', '16/06/2026', 'Sortie prévue'],
        ],
    },
    {
        slug: 'telemedicine',
        href: telemedicine(),
        label: 'Téléconsultation',
        title: 'Téléconsultation',
        description: 'Sessions vidéo et salle d’attente virtuelle.',
        icon: Video,
        group: 'Soins',
        actionLabel: 'Planifier une session',
        columns: ['Référence', 'Patient', 'Médecin', 'Créneau', 'Statut'],
        rows: [
            ['TEL-001', 'KONE Awa', 'Dr. Mehta', '16/06 14:00', 'Planifiée'],
            ['TEL-002', 'DIOP Moussa', 'Dr. Koné', '16/06 15:30', 'En attente'],
        ],
    },
    {
        slug: 'home-visits',
        href: homeVisits(),
        label: 'Visites à domicile',
        title: 'Visites à domicile',
        description: 'Demandes, affectations et tournées.',
        icon: MapPin,
        group: 'Soins',
        actionLabel: 'Nouvelle visite',
        columns: ['Référence', 'Patient', 'Adresse', 'Médecin', 'Statut'],
        rows: [
            ['VIS-001', 'KONE Awa', 'Cocody', 'Dr. Mehta', 'Planifiée'],
            ['VIS-002', 'DIOP Moussa', 'Marcory', 'Dr. Koné', 'En cours'],
            ['VIS-003', 'TRAORE Fatou', 'Abidjan', 'Dr. Diarra', 'Réalisée'],
        ],
    },
    {
        slug: 'billing',
        href: billing(),
        label: 'Facturation & paiement',
        title: 'Facturation & paiement',
        description: 'Factures, encaissements et modes de paiement.',
        icon: ReceiptText,
        group: 'Gestion',
        actionLabel: 'Créer une facture',
        columns: ['Facture', 'Patient', 'Montant', 'Mode', 'Statut'],
        rows: [
            ['FAC-2025-045', 'KONE Awa', '58 000 FCFA', 'Mobile Money', 'Payée'],
            ['FAC-2025-044', 'DIOP Moussa', '25 000 FCFA', 'Espèces', 'En attente'],
            ['FAC-2025-043', 'TRAORE Fatou', '18 000 FCFA', 'Assurance', 'Partielle'],
        ],
    },
    {
        slug: 'patient-portal',
        href: patientPortal(),
        label: 'Portail patient',
        title: 'Portail patient',
        description: 'Accès patient aux rendez-vous, résultats et carte.',
        icon: UserRound,
        group: 'Gestion',
        actionLabel: 'Inviter un patient',
        columns: ['Patient', 'N° patient', 'Dernière connexion', 'Prochain RDV', 'Statut'],
        rows: [
            ['KONE Awa', 'PAT-0001', 'Aujourd’hui 09:12', '20/06/2026', 'Actif'],
            ['DIOP Moussa', 'PAT-0002', 'Hier 17:45', '22/06/2026', 'Actif'],
        ],
    },
    {
        slug: 'analytics',
        href: analytics(),
        label: 'Statistiques & rapports',
        title: 'Statistiques & rapports',
        description: 'Indicateurs d’activité, recettes et satisfaction.',
        icon: BarChart3,
        group: 'Gestion',
        actionLabel: 'Générer un rapport',
        columns: ['Indicateur', 'Période', 'Valeur', 'Évolution', 'Statut'],
        rows: [
            ['Consultations', 'Ce mois', '12 480', '+12 %', 'Objectif atteint'],
            ['Patients', 'Ce mois', '3 240', '+8 %', 'Objectif atteint'],
            ['Recettes', 'Ce mois', '278 500 000 FCFA', '+5 %', 'En cours'],
            ['Satisfaction', 'Ce mois', '98 %', '+2 %', 'Objectif atteint'],
        ],
    },
    {
        slug: 'administration',
        href: administration(),
        label: 'Administration',
        title: 'Administration',
        description: 'Utilisateurs, rôles, services et paramètres.',
        icon: ShieldCheck,
        group: 'Système',
        actionLabel: 'Nouvel utilisateur',
        columns: ['Nom', 'Email', 'Rôle', 'Statut'],
        rows: [
            ['Dr. Mehta', 'docteur@clinic.ci', 'Médecin', 'Actif'],
            ['Infirmier01', 'infirmier@clinic.ci', 'Infirmier', 'Actif'],
            ['Admin01', 'admin@clinic.ci', 'Administrateur', 'Actif'],
        ],
    },
    {
        slug: 'notifications',
        href: notifications(),
        label: 'Notifications',
        title: 'Notifications',
        description: 'Rappels, résultats et alertes envoyés.',
        icon: Bell,
        group: 'Système',
        actionLabel: 'Nouvelle notification',
        columns: ['Notification', 'Destinataire', 'Canal', 'Date', 'Statut'],
        rows: [
            ['Rappel de rendez-vous', 'KONE Awa', 'SMS', 'Aujourd’hui 08:00', 'Envoyée'],
            ['Résultats disponibles – NFS', 'DIOP Moussa', 'Email', 'Hier 16:30', 'Envoyée'],
            ['Facture disponible', 'TRAORE Fatou', 'SMS', 'Hier 12:10', 'En attente'],
        ],
    },
];

export const clinicNavGroups: ClinicNavGroup[] = ['Principal', 'Soins', 'Gestion', 'Système'];

export function findClinicModule(slug: string): ClinicModule | undefined {
    return clinicModules.find((module) => module.slug === slug);
}
