package service;

import java.util.ArrayList;

import entity.Membre;
import entity.TypeUser;
import entity.User;

public class UserService {

    private static ArrayList<User> users = new ArrayList<>();
    private static int nextId = 1;

    static {
        users.add(new User(nextId, "admin@nattbi.com", "admin123", TypeUser.ADMIN, null));
        nextId++;
    }

    private UserService() {

    }

    public static User creerCompteMembre(Membre membre) {
        String email = membre.getTelephone();
        String motDePasse = "1234";
        User user = new User(nextId, email, motDePasse, TypeUser.MEMBRE, membre);
        nextId++;
        users.add(user);
        return user;
    }

    public static User authenticate(String email, String motDePasse) {
        for (User user : users) {
            if (user.getEmail().equals(email) && user.checkPassword(motDePasse)) {
                return user;
            }
        }
        throw new IllegalArgumentException("Email ou mot de passe incorrect.");
    }
}
