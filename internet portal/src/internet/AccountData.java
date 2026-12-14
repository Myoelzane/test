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
    private static final String serviceStatusFile = "service_status.txt";

    /** Marks the GCash account as linked for this user. No account details are saved. */
    public static boolean isPaymentAccountLinked(String username) {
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

    /** Saves only the username to indicate that the account was linked. */
    public static boolean linkPaymentAccount(String username) {
        if (username == null || username.isBlank()) {
            return false;
        }
        if (isPaymentAccountLinked(username)) {
            return true;
        }
        try (FileWriter writer = new FileWriter(paymentLinksFile, true)) {
            writer.write(username + System.lineSeparator());
            return true;
        } catch (IOException e) {
            return false;
        }
    }

    /** Saves a user's selected internet plan as an unpaid monthly bill. */
    public static boolean savePlanSelection(String username, String plan, String amount) {
        return saveServiceStatus(username, plan, amount, "TO BE PAID", "", "");
    }

    /** Marks the selected plan as paid after the payment screen confirms it. */
    public static boolean markPlanPaid(String username, String plan, String amount,
            String method, String date) {
        return saveServiceStatus(username, plan, amount, "PAID", method, date);
    }

    /** Returns the saved plan, amount, status, method, and date for one user. */
    public static String[] getPaymentDetails(String username) {
        if (username == null || username.isBlank()) {
            return new String[] {"", "", "", "", ""};
        }
        try (Scanner reader = new Scanner(new File(serviceStatusFile))) {
            while (reader.hasNextLine()) {
                String[] data = reader.nextLine().split("\\|", -1);
                if (data.length >= 4 && data[0].equals(username)) {
                    return new String[] {
                        data[1], data[2], data[3],
                        data.length > 4 ? data[4] : "",
                        data.length > 5 ? data[5] : ""
                    };
                }
            }
        } catch (IOException e) {
            // There is no saved payment yet.
        }
        return new String[] {"", "", "", "", ""};
    }

    /** Returns plan, bill amount, and payment status for the signed-in user. */
    public static String[] getServiceStatus(String username) {
        if (username == null || username.isBlank()) {
            return new String[] {"", "", ""};
        }
        try (Scanner reader = new Scanner(new File(serviceStatusFile))) {
            while (reader.hasNextLine()) {
                String[] data = reader.nextLine().split("\\|", -1);
                if (data.length >= 4 && data[0].equals(username)) {
                    return new String[] {data[1], data[2], data[3]};
                }
            }
        } catch (IOException e) {
            // No saved plan yet; use the defaults below.
        }
        return new String[] {"", "", ""};
    }

    private static boolean saveServiceStatus(String username, String plan,
            String amount, String status, String method, String date) {
        if (username == null || username.isBlank()) {
            return false;
        }
        java.nio.file.Path statusPath = new File(serviceStatusFile).toPath();
        try {
            java.util.List<String> rows = java.nio.file.Files.exists(statusPath)
                    ? java.nio.file.Files.readAllLines(statusPath)
                    : new java.util.ArrayList<>();
            String row = String.join("|", username, plan, amount, status,
                    method == null ? "" : method, date == null ? "" : date);
            boolean updated = false;
            for (int i = 0; i < rows.size(); i++) {
                String[] data = rows.get(i).split("\\|", -1);
                if (data.length > 0 && data[0].equals(username)) {
                    boolean samePlan = data.length > 1 && data[1].equals(plan);
                    boolean alreadyPaid = data.length > 3
                            && "PAID".equalsIgnoreCase(data[3]);
                    if (samePlan && alreadyPaid && "TO BE PAID".equals(status)) {
                        return true;
                    }
                    if (samePlan) {
                        String oldMethod = data.length > 4 ? data[4] : "";
                        String oldDate = data.length > 5 ? data[5] : "";
                        String newMethod = method == null || method.isBlank()
                                ? oldMethod : method;
                        String newDate = date == null || date.isBlank()
                                ? oldDate : date;
                        row = String.join("|", username, plan, amount, status,
                                newMethod, newDate);
                    }
                    rows.set(i, row);
                    updated = true;
                    break;
                }
            }
            if (!updated) {
                rows.add(row);
            }
            java.nio.file.Files.write(statusPath, rows);
            return true;
        } catch (IOException e) {
            return false;
        }
    }

    // Save account
    public static boolean saveAccount(String fullname, String username,
            String phone, String email, String address, String password) {

        try (FileWriter writer = new FileWriter(file, true)) {
            writer.write(fullname + "|" + username + "|"
                    + phone + "|" + email + "|" + address + "|" + password
                    + System.lineSeparator());
            return true;
        } catch (IOException e) {
            return false;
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
                || newPassword == null || newPassword.length() < 8) {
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
