import type { Car } from "./Car";

export class Client {

    private id: number;
    private name: string;
    private documentId: string;
    private cars: Car[];
    private selected: boolean;

    public constructor(p1: number, p2: string, p3: string) {
        this.id = p1;
        this.name = p2;
        this.documentId = p3;
        this.cars = [];
        this.selected = false;
    }


    public getId(): number {
        return this.id;
    }

    public getName(): string {
        return this.name;
    }

    public getDocumentId(): string {
        return this.documentId;
    }

    public getCars(): Car[] {
        return this.cars;
    }

    public setCars(cars: Car[]) {
        this.cars = cars;
    }

    public getSelected(): boolean {
        return this.selected;
    }

    public toggle() {
        this.selected = !this.selected;
    }
}
