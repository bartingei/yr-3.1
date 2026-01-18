import random
import time
import csv
import matplotlib.pyplot as plt

# -----------------------------
# QUICK SORT IMPLEMENTATION
# -----------------------------

def quick_sort(arr, low, high):
    """
    Quick Sort algorithm using recursion.
    - arr: the list to be sorted
    - low: starting index
    - high: ending index
    """
    if low < high:
        # Get the index of the pivot after partitioning
        pivot_index = partition(arr, low, high)

        # Recursively sort the left side of the pivot
        quick_sort(arr, low, pivot_index - 1)

        # Recursively sort the right side of the pivot
        quick_sort(arr, pivot_index + 1, high)


def partition(arr, low, high):
    """
    Partition function that arranges elements around a pivot.
    Elements smaller than pivot go left, bigger ones go right.
    """
    pivot = arr[high]  # Choose last element as pivot
    i = low - 1        # Pointer for smaller elements

    # Loop through the list and move smaller items to the front
    for j in range(low, high):
        if arr[j] <= pivot:
            i += 1
            # Swap elements
            arr[i], arr[j] = arr[j], arr[i]

    # Place pivot in the correct position
    arr[i + 1], arr[high] = arr[high], arr[i + 1]

    return i + 1  # Return pivot final index


# -----------------------------
# GENERATE RANDOM ARRAY
# -----------------------------
def generate_random_array(n):
    """
    Generates a list of 'n' random integers between 1 and 10,000.
    """
    return [random.randint(1, 10000) for _ in range(n)]


# -----------------------------
# RUN THE SORTING EXPERIMENT
# -----------------------------
def run_experiment():
    """
    Runs sorting tests on different array sizes.
    Measures time taken by Quick Sort for each size.
    """
    # Array sizes to test
    n_values = [100, 500, 1000, 2000, 5000, 10000, 15000, 20000]

    results = []  # Store (n, time) results

    print("=" * 60)
    print("QUICK SORT PERFORMANCE (Using Matplotlib)")
    print("=" * 60)
    print(f"{'Array Size':<15}{'Time (seconds)':<20}{'Sorted Correctly':<20}")
    print("-" * 60)

    for n in n_values:
        arr = generate_random_array(n)  # Create random array
        copy_arr = arr.copy()           # Make a copy to sort

        # Record start time
        start = time.time()
        quick_sort(copy_arr, 0, len(copy_arr) - 1)
        end = time.time()  # Record end time

        t = end - start  # Time difference
        sorted_ok = all(copy_arr[i] <= copy_arr[i+1] for i in range(len(copy_arr)-1))

        results.append((n, t))  # Store the result

        print(f"{n:<15}{t:<20.6f}{str(sorted_ok):<20}")

    return results


# -----------------------------
# SAVE RESULTS TO CSV
# -----------------------------
def save_results_csv(results):
    """
    Saves the experiment results into a CSV file.
    Helps with Excel or further analysis.
    """
    with open("results_quicksort.csv", "w", newline="") as file:
        writer = csv.writer(file)
        writer.writerow(["Array Size", "Time (seconds)"])

        # Write each row to the file
        for n, t in results:
            writer.writerow([n, round(t, 6)])

    print("\nResults saved to results_quicksort.csv")


# -----------------------------
# PLOT GRAPH USING MATPLOTLIB
# -----------------------------
def plot_graph(results):
    """
    Plots a graph of Time Taken vs Array Size using Matplotlib.
    Saves the graph as an image.
    """
    n_values = [n for n, _ in results]
    times = [t for _, t in results]

    plt.figure(figsize=(10, 6))   # Set graph size
    plt.plot(n_values, times, marker="o", linewidth=2)  # Plot line graph
    plt.xlabel("Array Size (n)")
    plt.ylabel("Time Taken (seconds)")
    plt.title("Quick Sort Performance Graph (Time vs n)")
    plt.grid(True)

    plt.savefig("quicksort_graph.png")  # Save graph image
    plt.show()  # Show graph on screen

    print("Graph saved as quicksort_graph.png")


# -----------------------------
# DISPLAY RESULTS AS TABLE
# -----------------------------
def display_table(results):
    """
    Displays results neatly in a table format.
    """
    print("\n" + "=" * 60)
    print("RESULTS TABLE")
    print("=" * 60)
    print(f"{'Point':<8}{'Array Size':<12}{'Time (s)':<12}{'Time (ms)':<12}")
    print("-" * 60)

    for i, (n, t) in enumerate(results, start=1):
        print(f"{i:<8}{n:<12}{t:<12.6f}{t * 1000:<12.3f}")


# -----------------------------
# MAIN FUNCTION
# -----------------------------
def main():
    """
    Main program that runs the full experiment:
    1. Sorts data for different n
    2. Saves CSV
    3. Displays table
    4. Plots graph
    """
    results = run_experiment()
    save_results_csv(results)
    display_table(results)
    plot_graph(results)

    print("\n" + "=" * 60)
    print("HOW TO RUN THIS PROGRAM")
    print("=" * 60)
    print("1. Install Python 3.10+")
    print("2. Install matplotlib: pip install matplotlib")
    print("3. Save the file as quicksort.py")
    print("4. Run using: python quicksort.py")
    print("5. Generated files:")
    print("   - results_quicksort.csv")
    print("   - quicksort_graph.png")


# Run program only when file is executed directly
if __name__ == "__main__":
    main()
