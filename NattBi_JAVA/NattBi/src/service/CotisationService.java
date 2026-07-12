package service;

import java.util.ArrayList;
import java.util.List;

import entity.Cotisation;
import entity.Cycle;
import entity.Membre;

public class CotisationService {

    private static ArrayList<Cotisation> cotisations = new ArrayList<>();
    private static int prochainId = 1;

    private CotisationService() {

    }

    public static Cotisation enregistrerCotisation(Membre membre, double montant, String datePaiement) {
        if (membre == null) {
            throw new IllegalArgumentException("Le membre est introuvable.");
        }
        if (montant <= 0) {
            throw new IllegalArgumentException("Le montant de la cotisation doit être strictement positif.");
        }

        Cycle cycleActif = CycleService.getCycleActif();
        if (cycleActif == null) {
            throw new IllegalArgumentException("Aucun cycle n'est actuellement en cours.");
        }
        if (aDejaCotise(membre, cycleActif)) {
            throw new IllegalArgumentException(membre.getNom() + " a déjà cotisé pour le cycle n°" + cycleActif.getNumero() + ".");
        }

        Cotisation cotisation = new Cotisation(prochainId, montant, datePaiement, membre, cycleActif);
        prochainId++;
        cotisations.add(cotisation);
        return cotisation;
    }

    private static boolean aDejaCotise(Membre membre, Cycle cycle) {
        for (Cotisation cotisation : cotisations) {
            if (cotisation.getMembre().getId() == membre.getId() && cotisation.getCycle().getId() == cycle.getId()) {
                return true;
            }
        }
        return false;
    }

    public static List<Cotisation> getAllCotisations() {
        return cotisations;
    }

    public static List<Cotisation> getCotisationsParCycle(Cycle cycle) {
        List<Cotisation> resultat = new ArrayList<>();
        for (Cotisation cotisation : cotisations) {
            if (cotisation.getCycle().getId() == cycle.getId()) {
                resultat.add(cotisation);
            }
        }
        return resultat;
    }

    public static List<Cotisation> getCotisationsParMembre(Membre membre) {
        List<Cotisation> resultat = new ArrayList<>();
        for (Cotisation cotisation : cotisations) {
            if (cotisation.getMembre().getId() == membre.getId()) {
                resultat.add(cotisation);
            }
        }
        return resultat;
    }

    public static List<Membre> getMembresQuiOntPaye(Cycle cycle) {
        List<Membre> resultat = new ArrayList<>();
        for (Cotisation cotisation : getCotisationsParCycle(cycle)) {
            resultat.add(cotisation.getMembre());
        }
        return resultat;
    }

    public static List<Membre> getMembresQuiDoiventPayer(Cycle cycle) {
        List<Membre> resultat = new ArrayList<>();
        List<Membre> ontPaye = getMembresQuiOntPaye(cycle);
        for (Membre membre : MembreService.getMembresActifs()) {
            boolean aPaye = false;
            for (Membre m : ontPaye) {
                if (m.getId() == membre.getId()) {
                    aPaye = true;
                    break;
                }
            }
            if (!aPaye) {
                resultat.add(membre);
            }
        }
        return resultat;
    }

    public static boolean aPayeCycle(Membre membre, Cycle cycle) {
        return aDejaCotise(membre, cycle);
    }

    public static double calculerTotalCycle(Cycle cycle) {
        double total = 0;
        for (Cotisation cotisation : getCotisationsParCycle(cycle)) {
            total += cotisation.getMontant();
        }
        return total;
    }
}
