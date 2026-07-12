package entity;

public class Cycle {
    private int id;
    private int numero;
    private String dateDebut;
    private double montantCible;
    private StatutCycle statut;
    private Membre beneficiaire;

    public Cycle(int id, int numero, String dateDebut, double montantCible) {
        this.id = id;
        this.numero = numero;
        this.dateDebut = dateDebut;
        this.montantCible = montantCible;
        this.statut = StatutCycle.EN_COURS;
        this.beneficiaire = null;
    }

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public int getNumero() {
        return numero;
    }

    public void setNumero(int numero) {
        this.numero = numero;
    }

    public String getDateDebut() {
        return dateDebut;
    }

    public void setDateDebut(String dateDebut) {
        this.dateDebut = dateDebut;
    }

    public double getMontantCible() {
        return montantCible;
    }

    public void setMontantCible(double montantCible) {
        this.montantCible = montantCible;
    }

    public StatutCycle getStatut() {
        return statut;
    }

    public void setStatut(StatutCycle statut) {
        this.statut = statut;
    }

    public Membre getBeneficiaire() {
        return beneficiaire;
    }

    public void setBeneficiaire(Membre beneficiaire) {
        this.beneficiaire = beneficiaire;
    }

    @Override
    public String toString() {
        String nomBeneficiaire = (beneficiaire == null) ? "Non désigné" : beneficiaire.getNom() + " " + beneficiaire.getPrenom();
        return "ID=" + id + ", Cycle n°" + numero + ", Début=" + dateDebut + ", Montant cible=" + montantCible
                + " FCFA, Statut=" + statut.name() + ", Bénéficiaire=" + nomBeneficiaire;
    }
}
