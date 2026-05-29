#include<iostream>
#include<string>
using namespace std;

class Vehicle {
    private:
       string brand;
       int year;

    public:
    Vehicle(string b, int y) {
        brand = b;
        year = y;
    }

    void setBrand(string b) {
        brand = b;
    }
    void setYear(int y) {
        year = y;
    }
    string getBrand() {
        return brand;
    }
    int getYear() {
        return year;
    }

    void display() {
        cout << "Vehicle Brand:" << brand <<"\nyear:" <<year << endl:
    }
};
public Vehicle {
    private:
       string carModel;

       public:
       Car(string b, string m, int y):
        Vehicle (b ,y) {
            carModel = m;
        }
        void setModel(string m) (
            carModel m;
        )
        string getModel() {
            return carModel;
        }
        cout << "Brand name:" << getBrand() << endl;
        cout << "carModel:" << carModel << endl;
        cout << "Year:" << year << endl;
    }
    };
    int main () {
        Car car1("BMW" , "X5" , 2020);
        Vehicle v_ptr;
        v_ptr = car1;
        v_ptr->display();
        return 0;
    }