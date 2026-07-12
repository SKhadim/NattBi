package view;

import java.util.List;
import java.util.Scanner;

import entity.Cotisation;
import entity.Cycle;
import entity.Membre;
import entity.StatutCycle;
import service.CotisationService;
import service.CycleService;
import service.MembreService;
import service.UserService;

public class AdminView {

    private static Scanner scanner = new Scanner(System.in);

    private AdminView() {

    }

    public static void menu() {
        int choix;
        do {
            System.out.println("\n===== Espace Admin =====");
            System.out.println("--- Gestion des membres ---");
            System.out.println("1. Ajouter un membre");
            System.out.println("2. Consulter la liste des membres");
            System.out.println("3. Modifier un membre");
            System.out.println("4. Supprimer (désactiver) un membre");
            System.out.println("--- Gestion des cycles ---");
            System.out.println("5. Créer un nouveau cycle");
            System.out.println("6. Consulter les cycles (actifs/fermés)");
            System.out.println("7. Modifier le cycle actif");
            System.out.println("8. Clôturer le cycle actif (désigner bénéficiaire)");
            System.out.println("--- Cotisations ---");
            System.out.println("9. Enregistrer une cotisation");
            System.out.println("10. Consulter l'historique des cotisations");
            System.out.println("11. Voir qui a payé / qui doit payer (cycle actif)");
            System.out.println("--- Rapports et suivi ---");
            System.out.println("12. Tableau de bord (cycle en cours)");
            System.out.println("13. Historique des cycles terminés");
            System.out.println("14. Se déconnecter");
            System.out.print("Votre choix : ");

            try {
                choix = Integer.parseInt(scanner.nextLine());
            } catch (NumberFormatException e) {
                System.out.println("Veuillez saisir un nombre valide.");
                choix = -1;
            }

            switch (choix) {
                case 1: creerMembre(); break;
                case 2: afficherMembres(); break;
                case 3: modifierMembre(); break;
                case 4: supprimerMembre(); break;
                case 5: creerCycle(); break;
                case 6: afficherCycles(); break;
                case 7: modifierCycleActif(); break;
                case 8: cloturerCycleActif(); break;
                case 9: enregistrerCotisation(); break;
                case 10: afficherHistoriqueCotisations(); break;
                case 11: afficherEtatPaiementCycleActif(); break;
                case 12: afficherTableauDeBord(); break;
                case 13: afficherHistoriqueCyclesTermines(); break;
                case 14: System.out.println("Déconnexion..."); break;
                default: System.out.println("Choix invalide, veuillez réessayer."); break;
            }
        } while (choix != 14);
    }

    

    private static void creerMembre() {
        System.out.print("Nom : ");
        String nom = scanner.nextLine();
        System.out.print("Prénom : ");
        String prenom = scanner.nextLine();
        System.out.print("Téléphone : ");
        String telephone = scanner.nextLine();
        System.out.print("Adresse : ");
        String adresse = scanner.nextLine();
        System.out.print("Date d'adhésion (JJ/MM/AAAA) : ");
        String dateAdhesion = scanner.nextLine();

        try {
            Membre membre = MembreService.ajouterMembre(nom, prenom, telephone, adresse, dateAdhesion);
            System.out.println("Membre ajouté avec succès : " + membre.toString());
            var compte = UserService.creerCompteMembre(membre);
            System.out.println("Compte de connexion créé -> email : " + compte.getEmail() + " | mot de passe : 1234");
        } catch (IllegalArgumentException e) {
            System.out.println("Erreur lors de l'ajout du membre : " + e.getMessage());
        }
    }

    private static void afficherMembres() {
        List<Membre> membres = MembreService.getAllMembres();
        if (membres.isEmpty()) {
            System.out.println("Aucun membre enregistré pour le moment.");
        } else {
            System.out.println("=== Liste des membres ===");
            for (Membre membre : membres) {
                System.out.println(membre.toString());
            }
        }
    }

    private static void modifierMembre() {
        System.out.print("ID du membre à modifier : ");
        int id;
        try {
            id = Integer.parseInt(scanner.nextLine());
        } catch (NumberFormatException e) {
            System.out.println("ID invalide.");
            return;
        }

        Membre membre = MembreService.rechercheParId(id);
        if (membre == null) {
            System.out.println("Aucun membre trouvé avec cet ID.");
            return;
        }

        System.out.println("Membre actuel : " + membre.toString());
        System.out.print("Nouveau nom (laisser vide pour garder \"" + membre.getNom() + "\") : ");
        String nom = scanner.nextLine();
        if (nom.trim().isEmpty()) nom = membre.getNom();

        System.out.print("Nouveau prénom (laisser vide pour garder \"" + membre.getPrenom() + "\") : ");
        String prenom = scanner.nextLine();
        if (prenom.trim().isEmpty()) prenom = membre.getPrenom();

        System.out.print("Nouveau téléphone (laisser vide pour garder \"" + membre.getTelephone() + "\") : ");
        String telephone = scanner.nextLine();
        if (telephone.trim().isEmpty()) telephone = membre.getTelephone();

        System.out.print("Nouvelle adresse (laisser vide pour garder \"" + membre.getAdresse() + "\") : ");
        String adresse = scanner.nextLine();
        if (adresse.trim().isEmpty()) adresse = membre.getAdresse();

        try {
            MembreService.modifierMembre(id, nom, prenom, telephone, adresse);
            System.out.println("Membre modifié avec succès : " + membre.toString());
        } catch (IllegalArgumentException e) {
            System.out.println("Erreur lors de la modification : " + e.getMessage());
        }
    }

    private static void supprimerMembre() {
        System.out.print("ID du membre à supprimer (désactiver) : ");
        int id;
        try {
            id = Integer.parseInt(scanner.nextLine());
        } catch (NumberFormatException e) {
            System.out.println("ID invalide.");
            return;
        }

        try {
            MembreService.desactiverMembre(id);
            System.out.println("Membre n°" + id + " désactivé avec succès.");
        } catch (IllegalArgumentException e) {
            System.out.println("Erreur lors de la suppression : " + e.getMessage());
        }
    }



    private static void creerCycle() {
        int numero;
        try {
            System.out.print("Numéro du cycle : ");
            numero = Integer.parseInt(scanner.nextLine());
        } catch (NumberFormatException e) {
            System.out.println("Numéro invalide.");
            return;
        }

        System.out.print("Date de début (JJ/MM/AAAA) : ");
        String dateDebut = scanner.nextLine();

        double montantCible;
        try {
            System.out.print("Montant cible par membre : ");
            montantCible = Double.parseDouble(scanner.nextLine());
        } catch (NumberFormatException e) {
            System.out.println("Montant invalide.");
            return;
        }

        try {
            Cycle cycle = CycleService.creerCycle(numero, dateDebut, montantCible);
            System.out.println("Cycle créé avec succès : " + cycle.toString());
        } catch (IllegalArgumentException e) {
            System.out.println("Erreur lors de la création du cycle : " + e.getMessage());
        }
    }

    private static void afficherCycles() {
        List<Cycle> cycles = CycleService.getAllCycles();
        if (cycles.isEmpty()) {
            System.out.println("Aucun cycle enregistré pour le moment.");
        } else {
            System.out.println("=== Liste des cycles (actifs et fermés) ===");
            for (Cycle cycle : cycles) {
                System.out.println(cycle.toString());
            }
        }
    }

    private static void modifierCycleActif() {
        Cycle cycleActif = CycleService.getCycleActif();
        if (cycleActif == null) {
            System.out.println("Aucun cycle n'est actuellement en cours.");
            return;
        }

        System.out.println("Cycle actuel : " + cycleActif.toString());
        System.out.print("Nouvelle date de début (laisser vide pour garder \"" + cycleActif.getDateDebut() + "\") : ");
        String dateDebut = scanner.nextLine();
        if (dateDebut.trim().isEmpty()) dateDebut = cycleActif.getDateDebut();

        System.out.print("Nouveau montant cible (laisser vide pour garder " + cycleActif.getMontantCible() + ") : ");
        String montantSaisi = scanner.nextLine();
        double montantCible;
        if (montantSaisi.trim().isEmpty()) {
            montantCible = cycleActif.getMontantCible();
        } else {
            try {
                montantCible = Double.parseDouble(montantSaisi);
            } catch (NumberFormatException e) {
                System.out.println("Montant invalide.");
                return;
            }
        }

        try {
            CycleService.modifierCycle(cycleActif.getId(), dateDebut, montantCible);
            System.out.println("Cycle modifié avec succès : " + cycleActif.toString());
        } catch (IllegalArgumentException e) {
            System.out.println("Erreur lors de la modification : " + e.getMessage());
        }
    }

    private static void cloturerCycleActif() {
        Cycle cycleActif = CycleService.getCycleActif();
        if (cycleActif == null) {
            System.out.println("Aucun cycle n'est actuellement en cours.");
            return;
        }

        Membre prevu = CycleService.getProchainBeneficiairePrevu();
        System.out.println("Cycle actif : " + cycleActif.toString());
        if (prevu != null) {
            System.out.println("Bénéficiaire prévu par le tournus : " + prevu.getNom() + " " + prevu.getPrenom() + " (ID=" + prevu.getId() + ")");
        }

        System.out.print("ID du membre bénéficiaire à désigner : ");
        int idBeneficiaire;
        try {
            idBeneficiaire = Integer.parseInt(scanner.nextLine());
        } catch (NumberFormatException e) {
            System.out.println("ID invalide.");
            return;
        }

        Membre beneficiaire = MembreService.rechercheParId(idBeneficiaire);
        if (beneficiaire == null) {
            System.out.println("Aucun membre trouvé avec cet ID.");
            return;
        }

        try {
            CycleService.fermerCycle(cycleActif.getId(), beneficiaire);
            System.out.println("Cycle n°" + cycleActif.getNumero() + " clôturé avec succès. Bénéficiaire : " + beneficiaire.getNom());
        } catch (IllegalArgumentException e) {
            System.out.println("Erreur lors de la clôture du cycle : " + e.getMessage());
        }
    }

   

    private static void enregistrerCotisation() {
        System.out.print("ID du membre : ");
        int idMembre;
        try {
            idMembre = Integer.parseInt(scanner.nextLine());
        } catch (NumberFormatException e) {
            System.out.println("ID invalide.");
            return;
        }

        Membre membre = MembreService.rechercheParId(idMembre);
        if (membre == null) {
            System.out.println("Aucun membre trouvé avec cet ID.");
            return;
        }

        double montant;
        try {
            System.out.print("Montant versé : ");
            montant = Double.parseDouble(scanner.nextLine());
        } catch (NumberFormatException e) {
            System.out.println("Montant invalide.");
            return;
        }

        System.out.print("Date de paiement (JJ/MM/AAAA) : ");
        String datePaiement = scanner.nextLine();

        try {
            Cotisation cotisation = CotisationService.enregistrerCotisation(membre, montant, datePaiement);
            System.out.println("Cotisation enregistrée avec succès : " + cotisation.toString());
        } catch (IllegalArgumentException e) {
            System.out.println("Erreur lors de l'enregistrement de la cotisation : " + e.getMessage());
        }
    }

    private static void afficherHistoriqueCotisations() {
        List<Cotisation> cotisations = CotisationService.getAllCotisations();
        if (cotisations.isEmpty()) {
            System.out.println("Aucune cotisation enregistrée pour le moment.");
        } else {
            System.out.println("=== Historique de toutes les cotisations ===");
            for (Cotisation cotisation : cotisations) {
                System.out.println(cotisation.toString());
            }
        }
    }

    private static void afficherEtatPaiementCycleActif() {
        Cycle cycleActif = CycleService.getCycleActif();
        if (cycleActif == null) {
            System.out.println("Aucun cycle n'est actuellement en cours.");
            return;
        }

        System.out.println("=== État des paiements - Cycle n°" + cycleActif.getNumero() + " ===");

        List<Membre> ontPaye = CotisationService.getMembresQuiOntPaye(cycleActif);
        System.out.println("--- Ont payé (" + ontPaye.size() + ") ---");
        for (Membre membre : ontPaye) {
            System.out.println(membre.getNom() + " " + membre.getPrenom());
        }

        List<Membre> doiventPayer = CotisationService.getMembresQuiDoiventPayer(cycleActif);
        System.out.println("--- Doivent encore payer (" + doiventPayer.size() + ") ---");
        for (Membre membre : doiventPayer) {
            System.out.println(membre.getNom() + " " + membre.getPrenom());
        }
    }


    private static void afficherTableauDeBord() {
        System.out.println("\n===== Tableau de bord =====");
        Cycle cycleActif = CycleService.getCycleActif();
        System.out.println("Nombre total de membres : " + MembreService.getAllMembres().size());
        System.out.println("Membres actifs : " + MembreService.getMembresActifs().size());
        System.out.println("Cycles clôturés : " + CycleService.getCyclesTermines().size());

        if (cycleActif == null) {
            System.out.println("Aucun cycle en cours actuellement.");
        } else {
            int nbActifs = MembreService.getMembresActifs().size();
            int nbOntPaye = CotisationService.getMembresQuiOntPaye(cycleActif).size();
            double total = CotisationService.calculerTotalCycle(cycleActif);
            double objectif = cycleActif.getMontantCible() * nbActifs;

            System.out.println("--- Cycle en cours : n°" + cycleActif.getNumero() + " ---");
            System.out.println("Date de début : " + cycleActif.getDateDebut());
            System.out.println("Montant cible par membre : " + cycleActif.getMontantCible() + " FCFA");
            System.out.println("Membres ayant payé : " + nbOntPaye + " / " + nbActifs);
            System.out.println("Total collecté : " + total + " FCFA / objectif " + objectif + " FCFA");

            Membre prevu = CycleService.getProchainBeneficiairePrevu();
            if (prevu != null) {
                System.out.println("Bénéficiaire prévu (tournus) : " + prevu.getNom() + " " + prevu.getPrenom());
            }
        }
    }

    private static void afficherHistoriqueCyclesTermines() {
        List<Cycle> termines = CycleService.getCyclesTermines();
        if (termines.isEmpty()) {
            System.out.println("Aucun cycle terminé pour le moment.");
        } else {
            System.out.println("=== Historique des cycles terminés ===");
            for (Cycle cycle : termines) {
                double total = CotisationService.calculerTotalCycle(cycle);
                System.out.println(cycle.toString() + ", Total collecté=" + total + " FCFA");
            }
        }
    }
}
