package entity;

public class User {
    private int id;
    private String email;
    private String motDePasse;
    private TypeUser role;
    private Membre membre;

    public User(int id, String email, String motDePasse, TypeUser role, Membre membre) {
        this.id = id;
        this.email = email;
        this.motDePasse = motDePasse;
        this.role = role;
        this.membre = membre;
    }

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public String getEmail() {
        return email;
    }

    public void setEmail(String email) {
        this.email = email;
    }

    public String getMotDePasse() {
        return motDePasse;
    }

    public void setMotDePasse(String motDePasse) {
        this.motDePasse = motDePasse;
    }

    public TypeUser getRole() {
        return role;
    }

    public void setRole(TypeUser role) {
        this.role = role;
    }

    public Membre getMembre() {
        return membre;
    }

    public void setMembre(Membre membre) {
        this.membre = membre;
    }

    public boolean checkPassword(String motDePasseSaisi) {
        return this.motDePasse.equals(motDePasseSaisi);
    }

    @Override
    public String toString() {
        return "Email=" + email + ", Rôle=" + role.name();
    }
}
