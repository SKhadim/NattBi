import java.util.Scanner;

import entity.TypeUser;
import entity.User;
import view.AdminView;
import view.AuthView;
import view.MembreView;

public class App {
    private static Scanner scanner = new Scanner(System.in);

    public static void main(String[] args) throws Exception {
        boolean continuer = true;

        System.out.println("===== Bienvenue sur NattBi =====");
        System.out.println("(Compte Admin par défaut -> email: admin@nattbi.com | mot de passe: admin123)");

        while (continuer) {
            System.out.println("\n1. Se connecter");
            System.out.println("2. Quitter");
            System.out.print("Choix : ");
            String choix = scanner.nextLine();

            if (choix.equals("1")) {
                User user = AuthView.login();
                if (user != null) {
                    if (user.getRole() == TypeUser.ADMIN) {
                        AdminView.menu();
                    } else {
                        MembreView.menu(user.getMembre());
                    }
                }
            } else if (choix.equals("2")) {
                System.out.println("Au revoir !");
                continuer = false;
            } else {
                System.out.println("Choix invalide, veuillez réessayer.");
            }
        }
    }
}
