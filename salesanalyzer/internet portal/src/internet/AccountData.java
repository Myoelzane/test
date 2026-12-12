/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */
package internet;
/**
 * 
 *
 * @author Personal
 */

import java.io.*;
import java.util.Scanner;
public class AccountData {
     static String file = "accounts.txt";
    private static final String paymentLinksFile = "payment_links.txt";

    /** Marks the sample GCash account as linked for this user. No account details are saved. */
    public static boolean isDemoGcashLinked(String username) {
        if (username == null || username.isBlank()) {
            return false;
        }
        try (Scanner reader = new Scanner(new File(paymentLinksFile))) {
            while (reader.hasNextLine()) {
                if (reader.nextLine().trim().equals(username)) {
                    return true;
                }
            }
        } catch (IOException e) {
            return false;
        }
        return false;
    }

    /** Saves only the username to indicate that the demo account was linked. */
    public static boolean linkDemoGcash(String username) {
        if (username == null || username.isBlank()) {
            return false;
        }
        if (isDemoGcashLinked(username)) {
            return true;
        }
        try (FileWriter writer = new FileWriter(paymentLinksFile, true)) {
            writer.write(username + System.lineSeparator());
            return true;
        } catch (IOException e) {
            return false;
        }
    }

    // Save account
    public static void saveAccount(String fullname, String username,
            String phone, String email, String address, String password) {

        try {
            FileWriter writer = new FileWriter(file, true);

            writer.write(fullname + "|" + username + "|"
                    + phone + "|" + email +"|"+ address + "|" + password + "\n");

            writer.close();

        } catch (IOException e) {
            System.out.println("Error saving account.");
        }
    }

    // Check if username exists
    public static boolean usernameExists(String username) {

        try {
            Scanner reader = new Scanner(new File(file));

            while (reader.hasNextLine()) {
                String[] data = reader.nextLine().split("\\|");

                if (data[1].equals(username)) {
                    reader.close();
                    return true;
                }
            }

            reader.close();

        } catch (Exception e) {
            return false;
        }

        return false;
    }

    // Check login
    public static boolean checkAccount(String username, String password) {

        try {
            Scanner reader = new Scanner(new File(file));

            while (reader.hasNextLine()) {
                String[] data = reader.nextLine().split("\\|", -1);

                // Older account rows have five fields; current rows have six.
                // In both formats, the password is the final field.
                if (data.length >= 5 && data[1].equals(username) &&
                    data[data.length - 1].equals(password)) {

                    reader.close();
                    return true;
                }
            }

            reader.close();

        } catch (Exception e) {
            return false;
        }

        return false;
    }

    // Return only the profile fields needed by the account settings screen.
    public static String[] findAccount(String username) {
        if (username == null || username.isEmpty()) {
            return null;
        }
        try (Scanner reader = new Scanner(new File(file))) {
            while (reader.hasNextLine()) {
                String[] data = reader.nextLine().split("\\|", -1);
                if (data.length >= 5 && data[1].equals(username)) {
                    return new String[] {data[0], data[1], data[2], data[3], data[4]};
                }
            }
        } catch (IOException e) {
            return null;
        }
        return null;
    }

    /** Updates the matching account's password after validating the current password. */
    public static boolean changePassword(String username, String currentPassword,
            String newPassword) {
        if (username == null || username.isBlank()) {
            return false;
        }
        java.nio.file.Path accountPath = new File(file).toPath();
        try {
            java.util.List<String> rows = java.nio.file.Files.readAllLines(accountPath);
            for (int i = 0; i < rows.size(); i++) {
                String[] data = rows.get(i).split("\\|", -1);
                if (data.length >= 5 && data[1].equals(username)
                        && data[data.length - 1].equals(currentPassword)) {
                    data[data.length - 1] = newPassword;
                    rows.set(i, String.join("|", data));
                    java.nio.file.Files.write(accountPath, rows);
                    return true;
                }
            }
        } catch (IOException e) {
            return false;
        }
        return false;
    }

    /** Updates a password after matching the username and registered email. */
    public static boolean resetPassword(String username, String email, String newPassword) {
        if (username == null || username.isBlank() || email == null || email.isBlank()
                || newPassword == null || newPassword.isEmpty() || newPassword.length() > 8) {
            return false;
        }
        java.nio.file.Path accountPath = new File(file).toPath();
        try {
            java.util.List<String> rows = java.nio.file.Files.readAllLines(accountPath);
            for (int i = 0; i < rows.size(); i++) {
                String[] data = rows.get(i).split("\\|", -1);
                if (data.length >= 6 && data[1].equals(username)
                        && data[3].equalsIgnoreCase(email)) {
                    data[data.length - 1] = newPassword;
                    rows.set(i, String.join("|", data));
                    java.nio.file.Files.write(accountPath, rows);
                    return true;
                }
            }
        } catch (IOException e) {
            return false;
        }
        return false;
    }

}
