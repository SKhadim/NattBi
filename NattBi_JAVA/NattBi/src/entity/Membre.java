package entity;

public class Membre {
    private int id;
    private String nom;
    private String prenom;
    private String telephone;
    private String adresse;
    private String dateAdhesion;
    private boolean actif;

    public Membre(int id, String nom, String prenom, String telephone, String adresse, String dateAdhesion) {
        this.id = id;
        this.nom = nom;
        this.prenom = prenom;
        this.telephone = telephone;
        this.adresse = adresse;
        this.dateAdhesion = dateAdhesion;
        this.actif = true;
    }

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public String getNom() {
        return nom;
    }

    public void setNom(String nom) {
        this.nom = nom;
    }

    public String getPrenom() {
        return prenom;
    }

    public void setPrenom(String prenom) {
        this.prenom = prenom;
    }

    public String getTelephone() {
        return telephone;
    }

    public void setTelephone(String telephone) {
        this.telephone = telephone;
    }

    public String getAdresse() {
        return adresse;
    }

    public void setAdresse(String adresse) {
        this.adresse = adresse;
    }

    public String getDateAdhesion() {
        return dateAdhesion;
    }

    public void setDateAdhesion(String dateAdhesion) {
        this.dateAdhesion = dateAdhesion;
    }

    public boolean isActif() {
        return actif;
    }

    public void setActif(boolean actif) {
        this.actif = actif;
    }

    @Override
    public String toString() {
        return "ID=" + id + ", Nom=" + nom + " " + prenom + ", Téléphone=" + telephone + ", Adresse=" + adresse
                + ", Adhésion=" + dateAdhesion + ", Actif=" + (actif ? "Oui" : "Non");
    }
}

