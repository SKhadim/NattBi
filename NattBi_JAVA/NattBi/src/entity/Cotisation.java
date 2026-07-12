package entity;

public class Cotisation {
    private int id;
    private double montant;
    private String datePaiement;
    private Membre membre;
    private Cycle cycle;

    public Cotisation(int id, double montant, String datePaiement, Membre membre, Cycle cycle) {
        this.id = id;
        this.montant = montant;
        this.datePaiement = datePaiement;
        this.membre = membre;
        this.cycle = cycle;
    }

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public double getMontant() {
        return montant;
    }

    public void setMontant(double montant) {
        this.montant = montant;
    }

    public String getDatePaiement() {
        return datePaiement;
    }

    public void setDatePaiement(String datePaiement) {
        this.datePaiement = datePaiement;
    }

    public Membre getMembre() {
        return membre;
    }

    public void setMembre(Membre membre) {
        this.membre = membre;
    }

    public Cycle getCycle() {
        return cycle;
    }

    public void setCycle(Cycle cycle) {
        this.cycle = cycle;
    }

    @Override
    public String toString() {
        return "ID=" + id + ", Membre=" + membre.getNom() + " " + membre.getPrenom() + ", Cycle n°" + cycle.getNumero()
                + ", Montant=" + montant + " FCFA, Date=" + datePaiement;
    }
}
