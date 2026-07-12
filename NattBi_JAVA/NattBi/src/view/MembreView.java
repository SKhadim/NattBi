package view;

import java.util.List;
import java.util.Scanner;

import entity.Cotisation;
import entity.Cycle;
import entity.Membre;
import service.CotisationService;
import service.CycleService;

public class MembreView {

    private static Scanner scanner = new Scanner(System.in);

    private MembreView() {

    }

    public static void menu(Membre membre) {
        int choix;
        do {
            System.out.println("\n Hello " + membre.getNom() + " " + membre.getPrenom() + " !!!");
            System.out.println("1. Consulter mon profil");
            System.out.println("2. Voir l'état de mes cotisations");
            System.out.println("3. Consulter le calendrier des cycles");
            System.out.println("4. Voir si c'est mon tour de bénéficier du fonds");
            System.out.println("5. Se déconnecter");
            System.out.print("Votre choix : ");

            try {
                choix = Integer.parseInt(scanner.nextLine());
            } catch (NumberFormatException e) {
                System.out.println("Veuillez saisir un nombre valide.");
                choix = -1;
            }

            switch (choix) {
                case 1: 
                        consulterProfil(membre);
                        break;
                case 2: 
                        voirEtatCotisations(membre); 
                        break;
                case 3: 
                        consulterCalendrierCycles(); 
                        break;
                case 4: 
                        voirSiCestMonTour(membre); 
                        break;
                case 5: 
                        System.out.println("Déconnexion..."); 
                        break;
                default: 
                        System.out.println("Choix invalide, veuillez réessayer."); 
                        break;
            }
        } while (choix != 5);
    }

    private static void consulterProfil(Membre membre) {
        System.out.println("=== Mon profil ===");
        System.out.println(membre.toString());
    }

    private static void voirEtatCotisations(Membre membre) {
        Cycle cycleActif = CycleService.getCycleActif();
        System.out.println("=== État de mes cotisations ===");

        if (cycleActif != null) {
            boolean aPaye = CotisationService.aPayeCycle(membre, cycleActif);
            System.out.println("Cycle en cours n°" + cycleActif.getNumero() + " : "
                    + (aPaye ? "Payé" : "En attente de paiement"));
        } else {
            System.out.println("Aucun cycle en cours actuellement.");
        }

        List<Cotisation> historique = CotisationService.getCotisationsParMembre(membre);
        System.out.println("--- Historique complet (" + historique.size() + " cotisation(s)) ---");
        if (historique.isEmpty()) {
            System.out.println("Aucune cotisation enregistrée pour l'instant.");
        } else {
            for (Cotisation cotisation : historique) {
                System.out.println(cotisation.toString());
            }
        }
    }

    private static void consulterCalendrierCycles() {
        List<Cycle> cycles = CycleService.getAllCycles();
        System.out.println("=== Calendrier des cycles ===");
        if (cycles.isEmpty()) {
            System.out.println("Aucun cycle n'a encore été créé.");
        } else {
            for (Cycle cycle : cycles) {
                System.out.println(cycle.toString());
            }
        }
    }

    private static void voirSiCestMonTour(Membre membre) {
        Cycle cycleActif = CycleService.getCycleActif();
        if (cycleActif == null) {
            System.out.println("Aucun cycle n'est actuellement en cours.");
            return;
        }

        Membre prevu = CycleService.getProchainBeneficiairePrevu();
        if (prevu != null && prevu.getId() == membre.getId()) {
            System.out.println("Oui, d'après le tournus, c'est vous qui êtes prévu comme bénéficiaire du cycle n°"
                    + cycleActif.getNumero() + " (sous réserve de la clôture par l'Admin).");
        } else if (prevu != null) {
            System.out.println("Non, ce n'est pas encore votre tour. Prochain bénéficiaire prévu : "
                    + prevu.getNom() + " " + prevu.getPrenom() + ".");
        } else {
            System.out.println("Tous les membres actifs ont déjà bénéficié du fonds au moins une fois. Un nouveau tournus va bientôt commencer.");
        }
    }
}
