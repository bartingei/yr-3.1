# ============================================================================
# MERGE SORT PERFORMANCE ANALYSIS
# Language: Python
# ============================================================================

import time
import random
import csv
import matplotlib.pyplot as plt


# ============================================================================
# PART I: MERGE SORT ALGORITHM
# ============================================================================

def merge(arr, left, mid, right):
    """Merge two sorted subarrays into one sorted section."""
    
    left_part = arr[left:mid + 1]
    right_part = arr[mid + 1:right + 1]

    i = j = 0
    k = left

    while i < len(left_part) and j < len(right_part):
        if left_part[i] <= right_part[j]:
            arr[k] = left_part[i]
            i += 1
        else:
            arr[k] = right_part[j]
            j += 1
        k += 1

    while i < len(left_part):
        arr[k] = left_part[i]
        i += 1
        k += 1

    while j < len(right_part):
        arr[k] = right_part[j]
        j += 1
        k += 1


def merge_sort(arr, left=0, right=None):
    """Recursively sorts an array using Merge Sort."""
    
    if right is None:
        right = len(arr) - 1

    if left < right:
        mid = (left + right) // 2
        merge_sort(arr, left, mid)
        merge_sort(arr, mid + 1, right)
        merge(arr, left, mid, right)


# ============================================================================
# PART II: PERFORMANCE MEASUREMENT
# ============================================================================

def measure_performance():
    """Measure Merge Sort execution time for various input sizes."""
    
    array_sizes = [100, 500, 1000, 2000, 5000, 10000, 15000, 20000]
    results = []

    print("=" * 60)
    print("MERGE SORT PERFORMANCE ANALYSIS")
    print("=" * 60)

    for size in array_sizes:
        data = [random.randint(1, 10000) for _ in range(size)]

        start = time.time()
        merge_sort(data)
        end = time.time()

        duration = end - start
        results.append((size, duration))

        is_sorted = all(data[i] <= data[i + 1] for i in range(len(data) - 1))

        print(f"Array Size: {size:>6} elements")
        print(f"Execution Time: {duration:.6f} seconds ({duration * 1000:.3f} ms)")
        print(f"Verification: {'✓ Sorted Correctly' if is_sorted else '✗ Failed'}")
        print("-" * 60)

    return results


# ============================================================================
# PART III: DATA EXPORT & VISUALIZATION
# ============================================================================

def save_results_csv(results, filename="merge_sort_results.csv"):
    """Save results to a CSV file."""
    
    with open(filename, "w", newline="") as file:
        writer = csv.writer(file)
        writer.writerow(["Array Size (n)", "Time (seconds)", "Time (milliseconds)"])

        for size, time_sec in results:
            writer.writerow([size, f"{time_sec:.6f}", f"{time_sec * 1000:.3f}"])

    print(f"✓ Results saved to {filename}")


def plot_results(results):
    """Generate and save performance graph."""
    
    sizes = [r[0] for r in results]
    times_ms = [r[1] * 1000 for r in results]

    plt.figure(figsize=(10, 6))
    plt.plot(sizes, times_ms, marker='o')
    plt.xlabel("Array Size (n)")
    plt.ylabel("Execution Time (ms)")
    plt.title("Merge Sort Performance Analysis")
    plt.grid(True)

    plt.savefig("merge_sort_graph.png", dpi=300)
    print("✓ Graph saved as merge_sort_graph.png")
    plt.show()


# ============================================================================
# MAIN PROGRAM
# ============================================================================

if __name__ == "__main__":
    results = measure_performance()
    save_results_csv(results)
    plot_results(results)

    print("=" * 60)
    print("ANALYSIS COMPLETE")
    print("=" * 60)
