package service;

import java.util.ArrayList;
import java.util.List;

import entity.Membre;

public class MembreService {

    private static ArrayList<Membre> membres = new ArrayList<>();
    private static int nextId = 1;

    private MembreService() {

    }

    public static Membre ajouterMembre(String nom, String prenom, String telephone, String adresse, String dateAdhesion) {
        if (nom == null || nom.trim().isEmpty()) {
            throw new IllegalArgumentException("Le nom du membre est obligatoire.");
        }
        if (telephone == null || telephone.trim().isEmpty()) {
            throw new IllegalArgumentException("Le téléphone du membre est obligatoire.");
        }

        Membre membre = new Membre(nextId, nom, prenom, telephone, adresse, dateAdhesion);
        nextId++;
        membres.add(membre);
        return membre;
    }

    public static boolean modifierMembre(int id, String nom, String prenom, String telephone, String adresse) {
        Membre membre = rechercheParId(id);
        if (membre == null) {
            throw new IllegalArgumentException("Aucun membre trouvé avec l'ID : " + id);
        }
        if (nom == null || nom.trim().isEmpty()) {
            throw new IllegalArgumentException("Le nom du membre est obligatoire.");
        }
        if (telephone == null || telephone.trim().isEmpty()) {
            throw new IllegalArgumentException("Le téléphone du membre est obligatoire.");
        }

        membre.setNom(nom);
        membre.setPrenom(prenom);
        membre.setTelephone(telephone);
        membre.setAdresse(adresse);
        return true;
    }

    public static List<Membre> getMembresActifs() {
        List<Membre> actifs = new ArrayList<>();
        for (Membre membre : membres) {
            if (membre.isActif()) {
                actifs.add(membre);
            }
        }
        return actifs;
    }

    public static List<Membre> getAllMembres() {
        return membres;
    }

    public static Membre rechercheParId(int id) {
        for (Membre membre : membres) {
            if (membre.getId() == id) {
                return membre;
            }
        }
        return null;
    }

    public static boolean desactiverMembre(int id) {
        Membre membre = rechercheParId(id);
        if (membre == null) {
            throw new IllegalArgumentException("Aucun membre trouvé avec l'ID : " + id);
        }
        if (!membre.isActif()) {
            throw new IllegalArgumentException("Ce membre est déjà inactif.");
        }
        membre.setActif(false);
        return true;
    }
}
