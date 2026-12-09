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

    // Save account
    public static void saveAccount(String fullname, String username,
            String phone, String address, String password) {

        try {
            FileWriter writer = new FileWriter(file, true);

            writer.write(fullname + "|" + username + "|"
                    + phone + "|" + address + "|" + password + "\n");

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
                String[] data = reader.nextLine().split("\\|");

                if (data[1].equals(username) &&
                    data[4].equals(password)) {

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
}
