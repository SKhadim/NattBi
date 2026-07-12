package view;

import java.util.Scanner;

import entity.User;
import service.UserService;

public class AuthView {

    private static Scanner scanner = new Scanner(System.in);

    private AuthView() {

    }

    public static User login() {
        System.out.println("\n--- Connexion ---");
        System.out.print("Email(ou Tel si vous êtes un membre) : ");
        String email = scanner.nextLine();
        System.out.print("Mot de passe : ");
        String motDePasse = scanner.nextLine();

        try {
            User user = UserService.authenticate(email, motDePasse);
            System.out.println("Connexion réussie. Bienvenue (" + user.getRole().name() + ") !");
            return user;
        } catch (IllegalArgumentException e) {
            System.out.println("Échec de connexion : " + e.getMessage());
            return null;
        }
    }
}
