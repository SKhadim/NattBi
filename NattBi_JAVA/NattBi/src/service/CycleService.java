package service;

import java.util.ArrayList;
import java.util.List;

import entity.Cycle;
import entity.Membre;
import entity.StatutCycle;

public class CycleService {

    private static ArrayList<Cycle> cycles = new ArrayList<>();
    private static int prochainId = 1;

    private CycleService() {

    }

    public static Cycle creerCycle(int numero, String dateDebut, double montantCible) {
        if (montantCible <= 0) {
            throw new IllegalArgumentException("Le montant cible doit être strictement positif.");
        }
        if (getCycleActif() != null) {
            throw new IllegalArgumentException("Un cycle est déjà en cours, veuillez le fermer avant d'en créer un nouveau.");
        }

        Cycle cycle = new Cycle(prochainId, numero, dateDebut, montantCible);
        prochainId++;
        cycles.add(cycle);
        return cycle;
    }

    public static boolean modifierCycle(int id, String dateDebut, double montantCible) {
        Cycle cycle = rechercheParId(id);
        if (cycle == null) {
            throw new IllegalArgumentException("Aucun cycle trouvé avec l'ID : " + id);
        }
        if (cycle.getStatut() == StatutCycle.FERME) {
            throw new IllegalArgumentException("Impossible de modifier un cycle déjà fermé.");
        }
        if (montantCible <= 0) {
            throw new IllegalArgumentException("Le montant cible doit être strictement positif.");
        }

        cycle.setDateDebut(dateDebut);
        cycle.setMontantCible(montantCible);
        return true;
    }

    public static List<Cycle> getAllCycles() {
        return cycles;
    }

    public static List<Cycle> getCyclesTermines() {
        List<Cycle> termines = new ArrayList<>();
        for (Cycle cycle : cycles) {
            if (cycle.getStatut() == StatutCycle.FERME) {
                termines.add(cycle);
            }
        }
        return termines;
    }

    public static Cycle getCycleActif() {
        for (Cycle cycle : cycles) {
            if (cycle.getStatut() == StatutCycle.EN_COURS) {
                return cycle;
            }
        }
        return null;
    }

    public static Cycle rechercheParId(int id) {
        for (Cycle cycle : cycles) {
            if (cycle.getId() == id) {
                return cycle;
            }
        }
        return null;
    }

    public static boolean fermerCycle(int id, Membre beneficiaire) {
        Cycle cycle = rechercheParId(id);
        if (cycle == null) {
            throw new IllegalArgumentException("Aucun cycle trouvé avec l'ID : " + id);
        }
        if (cycle.getStatut() == StatutCycle.FERME) {
            throw new IllegalArgumentException("Ce cycle est déjà fermé.");
        }
        if (beneficiaire == null) {
            throw new IllegalArgumentException("Un bénéficiaire doit être désigné pour fermer le cycle.");
        }
        cycle.setBeneficiaire(beneficiaire);
        cycle.setStatut(StatutCycle.FERME);
        return true;
    }


    public static Membre getProchainBeneficiairePrevu() {
        for (Membre membre : MembreService.getMembresActifs()) {
            boolean dejaBeneficiaire = false;
            for (Cycle cycle : cycles) {
                if (cycle.getStatut() == StatutCycle.FERME && cycle.getBeneficiaire() != null
                        && cycle.getBeneficiaire().getId() == membre.getId()) {
                    dejaBeneficiaire = true;
                    break;
                }
            }
            if (!dejaBeneficiaire) {
                return membre;
            }
        }
        return null;
    }
}
