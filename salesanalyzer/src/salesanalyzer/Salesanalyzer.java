package salesanalyzer;
import java.util.Scanner;
public class Salesanalyzer {
    static Scanner input = new Scanner (System.in);
    
    public static void showTitle(){
        System.out.println ("DAILY SALES ANALYZER");
    }
    
    public static void inputSales (int[]sales){
        for (int i = 0; i <sales.length; i++){
            System.out.print("Enter Sales for day " + (i+1) + " : ");
            sales[i] = input.nextInt();
        }
    }
    
    public static int getDailysales(){
        return 1000;
    }
    
    public static double computeAve(int[] sales){
        int total = 0;
        
        for (int sale : sales){
            total += sale;
        }
        return (double) total/sales.length;
    }
    
    public static int countSales(int[] sales, int dailysales ){
        int count = 0;
        for (int sale : sales){
            if (sale >= dailysales){
                count++;
            }
        }
        return count;
    }
    
    public static void displayResult(double average, int passingCount){
        System.out.println("\nAverage Sales: " + average);
        System.out.println("Days Target Net:  " + passingCount);
        if (average >= 1000){
            System.out.println("Overall Result: TARGET MET");
        }
        else {
            System.out.println("Overall Result: BELOW TARGET");
        }
    }
    
    public static void main(String[] args) {
        // Rodeo, Myoel Zane L.
        int[] sales = new int [5];
        showTitle();
        inputSales(sales);
        int dailysales = getDailysales();
        double average = computeAve(sales);
        int passingCount = countSales(sales, dailysales);
        displayResult(average, passingCount);
    }
    
}
